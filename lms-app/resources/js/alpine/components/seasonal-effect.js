const STORAGE_KEY = 'xiaomu_seasonal_effect_enabled';
const OPACITY_BUCKETS = [0.48, 0.7, 0.9];

function getInitialSeasonalState() {
    try {
        const saved = window.localStorage.getItem(STORAGE_KEY);
        if (saved === 'true') return true;
        if (saved === 'false') return false;
    } catch {
        // Ignore storage errors in restricted browsing modes
    }

    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return false;
    }

    return true;
}

function buildChristmasSprites(isDark) {
    const rgb = isDark ? '255, 255, 255' : '125, 168, 212';

    const dotSize = 16;
    const dotCanvas = document.createElement('canvas');
    dotCanvas.width = dotSize;
    dotCanvas.height = dotSize;
    const dCtx = dotCanvas.getContext('2d');
    if (dCtx) {
        const half = dotSize / 2;
        dCtx.beginPath();
        dCtx.arc(half, half, half - 1, 0, Math.PI * 2);
        dCtx.fillStyle = `rgba(${rgb}, ${isDark ? 0.95 : 0.72})`;
        dCtx.fill();

        if (!isDark) {
            dCtx.beginPath();
            dCtx.arc(half, half, half * 0.42, 0, Math.PI * 2);
            dCtx.fillStyle = 'rgba(255, 255, 255, 0.85)';
            dCtx.fill();
        }
    }

    const crystalSize = 28;
    const crystalCanvas = document.createElement('canvas');
    crystalCanvas.width = crystalSize;
    crystalCanvas.height = crystalSize;
    const cCtx = crystalCanvas.getContext('2d');
    if (cCtx) {
        const half = crystalSize / 2;
        const armLen = half - 2;
        const branchOffset = armLen * 0.58;
        const branchLen = armLen * 0.31;

        cCtx.translate(half, half);
        cCtx.strokeStyle = `rgba(${rgb}, ${isDark ? 0.95 : 0.8})`;
        cCtx.lineWidth = 1.6;
        cCtx.lineCap = 'round';

        cCtx.beginPath();
        for (let i = 0; i < 6; i += 1) {
            const theta = (Math.PI * 2 * i) / 6;
            const cos = Math.cos(theta);
            const sin = Math.sin(theta);

            cCtx.moveTo(0, 0);
            cCtx.lineTo(cos * armLen, sin * armLen);

            const bx = cos * branchOffset;
            const by = sin * branchOffset;
            cCtx.moveTo(bx, by);
            cCtx.lineTo(bx + Math.cos(theta + 0.55) * branchLen, by + Math.sin(theta + 0.55) * branchLen);
            cCtx.moveTo(bx, by);
            cCtx.lineTo(bx + Math.cos(theta - 0.55) * branchLen, by + Math.sin(theta - 0.55) * branchLen);
        }
        cCtx.stroke();
    }

    return [dotCanvas, crystalCanvas];
}

const THEME_PRESETS = {
    christmas: {
        counts: { mobile: 30, tablet: 45, desktop: 62 },
        buildSprites: buildChristmasSprites,
        createParticle(width, height, randomY) {
            const radius = 1.9 + Math.random() * 3.1;
            const isCrystal = radius > 3.3 && Math.random() < 0.42;
            const drawSize = Math.round(isCrystal ? radius * 3.4 : radius * 2.1);

            return {
                x: Math.random() * width,
                y: randomY ? Math.random() * height : -16 - Math.random() * 30,
                drawSize,
                halfSize: drawSize >> 1,
                speedY: 0.65 + (radius / 5.0) * 1.05 + Math.random() * 0.25,
                swayAmplitude: 0.3 + Math.random() * 0.55,
                angle: Math.random() * Math.PI * 2,
                angleSpeed: 0.01 + Math.random() * 0.014,
                opacity: OPACITY_BUCKETS[Math.floor(Math.random() * OPACITY_BUCKETS.length)],
                spriteIndex: isCrystal ? 1 : 0,
            };
        },
    },
};

export const seasonalStore = {
    enabled: getInitialSeasonalState(),

    init() {
        window.addEventListener('storage', (event) => {
            if (event.key === STORAGE_KEY) {
                this.enabled = event.newValue === 'true';
            }
        });
    },

    toggle() {
        this.enabled = !this.enabled;
        try {
            window.localStorage.setItem(STORAGE_KEY, String(this.enabled));
        } catch {
            // Ignore storage errors in restricted browsing modes
        }
    },
};

export const seasonalScene = () => ({
    get isEnabled() {
        return Boolean(this.$store?.seasonal?.enabled);
    },
});

export const seasonalToggle = (labels = {}) => ({
    labelOn: labels.on || 'Tắt hiệu ứng theo mùa',
    labelOff: labels.off || 'Bật hiệu ứng theo mùa',

    get isEnabled() {
        return Boolean(this.$store?.seasonal?.enabled);
    },

    get tooltip() {
        return this.isEnabled ? this.labelOn : this.labelOff;
    },

    toggle() {
        this.$store?.seasonal?.toggle();
    },
});

export const seasonalCanvas = (theme = 'christmas') => ({
    theme,
    preset: null,
    ctx: null,
    sprites: null,
    particles: [],
    width: 0,
    height: 0,
    rafId: null,
    lastTime: 0,
    isDark: false,
    resizeTimer: null,
    themeObserver: null,
    handleResizeBound: null,
    handleVisibilityBound: null,

    init() {
        this.preset = THEME_PRESETS[this.theme] || null;
        if (!this.preset) return;

        const canvas = this.$el;
        if (!canvas || typeof canvas.getContext !== 'function') return;

        this.ctx = canvas.getContext('2d', { alpha: true });
        if (!this.ctx) return;

        this.updateThemeState(true);
        this.resizeCanvas();
        this.seedParticles();

        this.themeObserver = new MutationObserver(() => {
            this.updateThemeState(false);
        });
        this.themeObserver.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['class'],
        });

        this.handleResizeBound = () => {
            clearTimeout(this.resizeTimer);
            this.resizeTimer = setTimeout(() => {
                this.resizeCanvas();
                this.adjustParticleCount();
            }, 150);
        };
        window.addEventListener('resize', this.handleResizeBound, { passive: true });

        this.handleVisibilityBound = () => {
            if (document.hidden) {
                this.stopAnimation();
            } else if (this.$store?.seasonal?.enabled) {
                this.startAnimation();
            }
        };
        document.addEventListener('visibilitychange', this.handleVisibilityBound);

        this.$watch('$store.seasonal.enabled', (enabled) => {
            if (enabled) {
                this.resizeCanvas();
                if (this.particles.length === 0) {
                    this.seedParticles();
                }
                this.startAnimation();
            } else {
                this.stopAnimation();
                this.clearCanvas();
            }
        });

        if (this.$store?.seasonal?.enabled && !document.hidden) {
            this.startAnimation();
        }
    },

    destroy() {
        this.stopAnimation();
        clearTimeout(this.resizeTimer);

        if (this.themeObserver) {
            this.themeObserver.disconnect();
            this.themeObserver = null;
        }
        if (this.handleResizeBound) {
            window.removeEventListener('resize', this.handleResizeBound);
        }
        if (this.handleVisibilityBound) {
            document.removeEventListener('visibilitychange', this.handleVisibilityBound);
        }
    },

    updateThemeState(force = false) {
        const nextDark = document.documentElement.classList.contains('dark');
        if (force || nextDark !== this.isDark || !this.sprites) {
            this.isDark = nextDark;
            this.sprites = this.preset.buildSprites(this.isDark);
        }
    },

    getTargetCount() {
        const counts = this.preset.counts;
        if (window.innerWidth < 640) return counts.mobile;
        if (window.innerWidth < 1024) return counts.tablet;
        return counts.desktop;
    },

    resizeCanvas() {
        const canvas = this.$el;
        this.width = window.innerWidth;
        this.height = window.innerHeight;
        canvas.width = this.width;
        canvas.height = this.height;
    },

    seedParticles() {
        const count = this.getTargetCount();
        this.particles = [];
        for (let i = 0; i < count; i += 1) {
            this.particles.push(this.preset.createParticle(this.width, this.height, true));
        }
        this.particles.sort((a, b) => a.opacity - b.opacity);
    },

    adjustParticleCount() {
        const target = this.getTargetCount();
        if (this.particles.length < target) {
            const missing = target - this.particles.length;
            for (let i = 0; i < missing; i += 1) {
                this.particles.push(this.preset.createParticle(this.width, this.height, true));
            }
            this.particles.sort((a, b) => a.opacity - b.opacity);
        } else if (this.particles.length > target) {
            this.particles.length = target;
        }
    },

    startAnimation() {
        if (this.rafId !== null || document.hidden || !this.$store?.seasonal?.enabled) return;

        this.lastTime = performance.now();
        const loop = (now) => {
            if (!this.$store?.seasonal?.enabled || document.hidden) {
                this.rafId = null;
                return;
            }

            const dt = Math.min((now - this.lastTime) / 16.67, 2.5);
            this.lastTime = now;

            this.renderFrame(dt);
            this.rafId = window.requestAnimationFrame(loop);
        };

        this.rafId = window.requestAnimationFrame(loop);
    },

    stopAnimation() {
        if (this.rafId !== null) {
            window.cancelAnimationFrame(this.rafId);
            this.rafId = null;
        }
    },

    clearCanvas() {
        if (this.ctx) {
            this.ctx.clearRect(0, 0, this.width, this.height);
        }
    },

    renderFrame(dt) {
        const ctx = this.ctx;
        const sprites = this.sprites;
        if (!ctx || !sprites) return;

        ctx.clearRect(0, 0, this.width, this.height);

        let lastAlpha = -1;
        for (let i = 0; i < this.particles.length; i += 1) {
            const p = this.particles[i];

            p.angle += p.angleSpeed * dt;
            p.y += p.speedY * dt;
            p.x += Math.sin(p.angle) * p.swayAmplitude * dt;

            if (p.y > this.height + 16) {
                p.y = -16;
                p.x = Math.random() * this.width;
            } else if (p.x > this.width + 16) {
                p.x = -16;
            } else if (p.x < -16) {
                p.x = this.width + 16;
            }

            if (p.opacity !== lastAlpha) {
                ctx.globalAlpha = p.opacity;
                lastAlpha = p.opacity;
            }

            const sprite = sprites[p.spriteIndex] || sprites[0];
            ctx.drawImage(
                sprite,
                (p.x - p.halfSize) | 0,
                (p.y - p.halfSize) | 0,
                p.drawSize,
                p.drawSize
            );
        }

        ctx.globalAlpha = 1;
    },
});

export default { seasonalStore, seasonalCanvas, seasonalToggle, seasonalScene };
