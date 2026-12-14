<div
    data-seasonal-root
    x-data="seasonalScene"
    x-show="isEnabled"
    x-cloak
    x-transition:enter="transition ease-out duration-500"
    x-transition:enter-start="opacity-0 translate-y-4"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-300"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-4"
    aria-hidden="true"
    class="seasonal-scene fixed inset-x-0 bottom-0 z-[45] pointer-events-none select-none overflow-x-clip"
>
    <svg
        class="w-full h-6 sm:h-8 block"
        viewBox="0 0 1440 44"
        preserveAspectRatio="none"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
    >
        <path
            d="M0 24C140 8 280 12 430 26C590 40 760 36 930 24C1100 12 1280 6 1440 20V44H0V24Z"
            class="fill-sky-100/80 dark:fill-slate-200/30"
        />
        <path
            d="M0 30C190 16 360 32 560 36C760 40 940 28 1140 22C1270 18 1365 22 1440 28V44H0V30Z"
            class="fill-white/95 dark:fill-slate-100/85"
        />
        <path
            d="M0 30C190 16 360 32 560 36C760 40 940 28 1140 22C1270 18 1365 22 1440 28"
            class="stroke-sky-200/80 dark:stroke-white/80"
            stroke-width="1.5"
        />
    </svg>

    <div class="hidden sm:block absolute bottom-0 left-3 lg:left-[17rem]">
        <svg
            class="w-40 h-24 md:w-48 md:h-28 overflow-visible"
            viewBox="0 0 242 148"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
        >
            <g opacity="0.92">
                <rect x="44" y="122" width="10" height="18" rx="2" fill="#6b3e26" />
                <path d="M49 74L16 125C15 126.5 16.1 128.5 17.9 128.5H80.1C81.9 128.5 83 126.5 82 125L49 74Z" fill="#13462d" />
                <path d="M49 48L22 92C21.1 93.5 22.1 95.5 23.9 95.5H74.1C75.9 95.5 76.9 93.5 76 92L49 48Z" fill="#175436" />
                <path d="M49 24L28 62C27.2 63.5 28.2 65.2 29.9 65.2H68.1C69.8 65.2 70.8 63.5 70 62L49 24Z" fill="#1d6541" />
                <path d="M31 61C38 64 44 62 49 64C55 65 61 62.5 67 61L69.5 64C70 64.7 69.5 65.2 68.4 65.2H29.6C28.5 65.2 28 64.7 28.5 64L31 61Z" fill="#f8fafc" opacity="0.9" />
                <path d="M25 91C34 94.5 42 92.5 49 94.5C57 96 65 93 73 91L75.5 94.2C76 94.9 75.5 95.5 74.4 95.5H23.6C22.5 95.5 22 94.9 22.5 94.2L25 91Z" fill="#f8fafc" opacity="0.88" />
            </g>

            <g>
                <rect x="97" y="122" width="12" height="19" rx="2.5" fill="#7c4a2d" />
                <path d="M103 82L66 126C64.8 127.5 65.9 129.8 67.8 129.8H138.2C140.1 129.8 141.2 127.5 140 126L103 82Z" fill="#185938" />
                <path d="M103 58L72 97C70.9 98.4 71.9 100.5 73.7 100.5H132.3C134.1 100.5 135.1 98.4 134 97L103 58Z" fill="#1f6e45" />
                <path d="M103 36L79 70C78 71.4 79 73.3 80.7 73.3H125.3C127 73.3 128 71.4 127 70L103 36Z" fill="#278353" />
                <path d="M82 69C89 72 96 70.5 103 72.2C110 73.5 117 71 124 69L126.5 72.1C127 72.7 126.5 73.3 125.5 73.3H80.5C79.5 73.3 79 72.7 79.5 72.1L82 69Z" fill="#f8fafc" opacity="0.92" />
                <path d="M75 96C84 99.5 94 97.5 103 99.5C112 101 122 98 131 96L133.6 99.2C134 99.8 133.5 100.5 132.5 100.5H73.5C72.5 100.5 72 99.8 72.4 99.2L75 96Z" fill="#f8fafc" opacity="0.9" />
                <path d="M87 60C96 65 110 65 119 60" stroke="#fbbf24" stroke-width="1.5" stroke-linecap="round" stroke-dasharray="2 3" opacity="0.85" />
                <path d="M79 86C93 93 113 93 127 86" stroke="#fbbf24" stroke-width="1.5" stroke-linecap="round" stroke-dasharray="2 3" opacity="0.85" />
                <path d="M73 114C90 122 116 122 133 114" stroke="#fbbf24" stroke-width="1.5" stroke-linecap="round" stroke-dasharray="2 3" opacity="0.85" />
                <circle cx="96" cy="59" r="2.5" fill="#e07a5f" class="seasonal-light seasonal-light-delay-1" />
                <circle cx="111" cy="63" r="2.4" fill="#fde047" class="seasonal-light seasonal-light-delay-2" />
                <circle cx="88" cy="85" r="2.7" fill="#38bdf8" class="seasonal-light seasonal-light-delay-3" />
                <circle cx="105" cy="89" r="2.8" fill="#e07a5f" class="seasonal-light" />
                <circle cx="119" cy="85" r="2.6" fill="#fbbf24" class="seasonal-light seasonal-light-delay-1" />
                <circle cx="82" cy="113" r="2.9" fill="#fbbf24" class="seasonal-light seasonal-light-delay-2" />
                <circle cx="101" cy="117" r="3" fill="#f43f5e" class="seasonal-light seasonal-light-delay-3" />
                <circle cx="121" cy="112" r="2.8" fill="#38bdf8" class="seasonal-light" />
                <path d="M103 24.5L105.4 29.7L111 30.5L107 34.4L107.9 40L103 37.3L98.1 40L99 34.4L95 30.5L100.6 29.7L103 24.5Z" fill="#fbbf24" stroke="#fef08a" stroke-width="0.9" stroke-linejoin="round" class="seasonal-star" />
            </g>

            <g>
                <rect x="155" y="128" width="8" height="13" rx="2" fill="#7c4a2d" />
                <path d="M159 102L138 130C137.2 131.1 138 132.6 139.4 132.6H178.6C180 132.6 180.8 131.1 180 130L159 102Z" fill="#1f6e45" />
                <path d="M159 84L143 108C142.3 109.1 143 110.5 144.3 110.5H173.7C175 110.5 175.7 109.1 175 108L159 84Z" fill="#298a57" />
                <path d="M146 107.2C151 109.6 156 108.4 159 109.5C163 110.5 168 108.8 172 107.2L174 109.6C174.4 110.1 174 110.5 173.2 110.5H144.8C144 110.5 143.6 110.1 144 109.6L146 107.2Z" fill="#f8fafc" opacity="0.92" />
                <circle cx="155" cy="100" r="2.2" fill="#fde047" class="seasonal-light seasonal-light-delay-2" />
                <circle cx="165" cy="118" r="2.4" fill="#e07a5f" class="seasonal-light seasonal-light-delay-1" />
            </g>

            <g>
                <rect x="75" y="129" width="15" height="12" rx="2" fill="#e07a5f" />
                <rect x="81.3" y="129" width="2.4" height="12" fill="#fef3c7" />
                <rect x="75" y="133.8" width="15" height="2.2" fill="#fef3c7" />
            </g>

            <g>
                <path d="M196 116L185 108M188 110L186 105" stroke="#7c4a2d" stroke-width="1.8" stroke-linecap="round" />
                <path d="M216 116L228 106M224 109L227 104" stroke="#7c4a2d" stroke-width="1.8" stroke-linecap="round" />
                <circle cx="206" cy="129" r="13.5" fill="#ffffff" stroke="#cbd5e1" stroke-width="1.2" />
                <circle cx="206" cy="108" r="9.5" fill="#ffffff" stroke="#cbd5e1" stroke-width="1.2" />
                <rect x="197.5" y="114.5" width="17" height="4.2" rx="2.1" fill="#e07a5f" />
                <path d="M210 117.5L214.5 127.5L210.2 128.5L206.5 118.5Z" fill="#c86349" />
                <circle cx="206" cy="125" r="1.4" fill="#334155" />
                <circle cx="206" cy="131" r="1.4" fill="#334155" />
                <circle cx="202.5" cy="106.5" r="1.2" fill="#1e293b" />
                <circle cx="209.5" cy="106.5" r="1.2" fill="#1e293b" />
                <circle cx="200.5" cy="109.5" r="1.5" fill="#fda4af" opacity="0.7" />
                <circle cx="211.5" cy="109.5" r="1.5" fill="#fda4af" opacity="0.7" />
                <path d="M206 107.8L213.5 109.2L206 110.5Z" fill="#f97316" />
                <path d="M203 111.5C204.6 113 207.4 113 209 111.5" stroke="#334155" stroke-width="1.1" stroke-linecap="round" />
                <path d="M197 101.5C197.5 94.5 201.5 91 206 91C210.5 91 214.5 94.5 215 101.5H197Z" fill="#e07a5f" />
                <rect x="195.8" y="99.5" width="20.4" height="3.6" rx="1.8" fill="#fef3c7" stroke="#e2e8f0" stroke-width="0.6" />
                <circle cx="206" cy="89.5" r="2.6" fill="#fef3c7" />
            </g>
        </svg>
    </div>

    <div class="hidden xl:block absolute bottom-1 right-[24%] opacity-80">
        <svg class="w-16 h-14 overflow-visible" viewBox="0 0 70 60" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="20" y="49" width="5" height="8" rx="1.2" fill="#7c4a2d" />
            <path d="M22.5 27L9 50C8.4 51 9.1 52 10.2 52H34.8C35.9 52 36.6 51 36 50L22.5 27Z" fill="#1d6541" />
            <path d="M22.5 15L12 34C11.5 34.9 12.1 36 13.1 36H31.9C32.9 36 33.5 34.9 33 34L22.5 15Z" fill="#278353" />
            <circle cx="20" cy="31" r="1.8" fill="#fbbf24" class="seasonal-light seasonal-light-delay-3" />

            <rect x="47" y="51" width="4" height="6" rx="1" fill="#7c4a2d" />
            <path d="M49 34L39 52C38.5 52.8 39.1 53.8 40 53.8H58C58.9 53.8 59.5 52.8 59 52L49 34Z" fill="#23754a" />
            <circle cx="49" cy="44" r="1.6" fill="#e07a5f" class="seasonal-light seasonal-light-delay-1" />
        </svg>
    </div>

    <div class="absolute bottom-0 right-12 sm:right-16 md:right-20">
        <svg
            class="w-40 h-24 sm:w-52 sm:h-32 md:w-60 md:h-36 overflow-visible"
            viewBox="-36 0 256 150"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
        >
            <g>
                <path d="M-15 117L-27 109M-23 111L-26 106" stroke="#7c4a2d" stroke-width="1.8" stroke-linecap="round" />
                <path d="M5 117L16 109M12 112L15 107" stroke="#7c4a2d" stroke-width="1.8" stroke-linecap="round" />
                <circle cx="-5" cy="130" r="14" fill="#ffffff" stroke="#cbd5e1" stroke-width="1.2" />
                <circle cx="-5" cy="108.5" r="9.8" fill="#ffffff" stroke="#cbd5e1" stroke-width="1.2" />
                <rect x="-13.8" y="115" width="17.6" height="4.4" rx="2.2" fill="#dc2626" />
                <path d="M-11.5 118.2L-15 129L-10.5 129.8L-7.8 119.2Z" fill="#b91c1c" />
                <circle cx="-5" cy="126" r="1.4" fill="#334155" />
                <circle cx="-5" cy="132.5" r="1.4" fill="#334155" />
                <circle cx="-8.5" cy="107" r="1.2" fill="#1e293b" />
                <circle cx="-1.5" cy="107" r="1.2" fill="#1e293b" />
                <circle cx="-10.5" cy="110" r="1.5" fill="#fda4af" opacity="0.7" />
                <circle cx="0.5" cy="110" r="1.5" fill="#fda4af" opacity="0.7" />
                <path d="M-5 108.3L-12.8 109.7L-5 111Z" fill="#f97316" />
                <path d="M-8 112C-6.4 113.5 -3.6 113.5 -2 112" stroke="#334155" stroke-width="1.1" stroke-linecap="round" />
                <rect x="-17" y="98.5" width="24" height="3" rx="1.5" fill="#1e293b" />
                <rect x="-12.5" y="86.5" width="15" height="12.5" rx="2" fill="#1e293b" />
                <rect x="-12.5" y="95.2" width="15" height="3" fill="#dc2626" />
            </g>

            <g opacity="0.95">
                <rect x="40" y="128" width="8" height="14" rx="2" fill="#7c4a2d" />
                <path d="M44 98L21 130C20.2 131.2 21 132.8 22.4 132.8H65.6C67 132.8 67.8 131.2 67 130L44 98Z" fill="#185938" />
                <path d="M44 76L26 105C25.3 106.1 26.1 107.6 27.4 107.6H60.6C61.9 107.6 62.7 106.1 62 105L44 76Z" fill="#23784c" />
                <path d="M29 104C35 106.8 40 105.5 44 106.6C49 107.6 54 105.8 59 104L61.2 106.7C61.6 107.2 61.2 107.6 60.4 107.6H27.6C26.8 107.6 26.4 107.2 26.8 106.7L29 104Z" fill="#f8fafc" opacity="0.92" />
                <circle cx="40" cy="96" r="2.3" fill="#38bdf8" class="seasonal-light seasonal-light-delay-2" />
                <circle cx="51" cy="116" r="2.5" fill="#fbbf24" class="seasonal-light seasonal-light-delay-3" />
            </g>

            <g opacity="0.9">
                <rect x="163" y="124" width="10" height="17" rx="2" fill="#6b3e26" />
                <path d="M168 82L139 126C138.1 127.4 139.1 129.3 140.8 129.3H195.2C196.9 129.3 197.9 127.4 197 126L168 82Z" fill="#144b30" />
                <path d="M168 58L144 96C143.2 97.3 144.1 99 145.7 99H190.3C191.9 99 192.8 97.3 192 96L168 58Z" fill="#1a5e3c" />
                <path d="M168 38L150 69C149.3 70.2 150.2 71.8 151.6 71.8H184.4C185.8 71.8 186.7 70.2 186 69L168 38Z" fill="#217248" />
                <path d="M153 68C159 70.6 164 69.2 168 70.4C173 71.5 178 69.5 183 68L185.2 70.9C185.6 71.4 185.2 71.8 184.3 71.8H151.7C150.8 71.8 150.4 71.4 150.8 70.9L153 68Z" fill="#f8fafc" opacity="0.9" />
                <circle cx="163" cy="60" r="2.2" fill="#fde047" class="seasonal-light seasonal-light-delay-1" />
                <circle cx="176" cy="86" r="2.5" fill="#e07a5f" class="seasonal-light seasonal-light-delay-3" />
            </g>

            <g>
                <rect x="103" y="118" width="16" height="23" rx="3" fill="#7c4a2d" />
                <rect x="103" y="118" width="6" height="23" rx="2" fill="#945b3a" opacity="0.65" />
                <path d="M111 72L67 122C65.5 123.8 66.8 126.5 69.2 126.5H152.8C155.2 126.5 156.5 123.8 155 122L111 72Z" fill="#175435" />
                <path d="M111 72L75 122H111V72Z" fill="#1d6540" opacity="0.55" />
                <path d="M72 120C79 125 87 122 95 125C103 127 111 123 119 125.5C127 127.5 136 123 150 120.5L154 124.5C154.5 125.5 153.8 126.5 152.6 126.5H69.4C68.2 126.5 67.5 125.5 68 124.5L72 120Z" fill="#f8fafc" opacity="0.92" />
                <path d="M111 47L75 91C73.6 92.7 74.8 95.2 77 95.2H145C147.2 95.2 148.4 92.7 147 91L111 47Z" fill="#1d6942" />
                <path d="M111 47L82 91H111V47Z" fill="#257d50" opacity="0.55" />
                <path d="M80 89.5C87 93.5 94 91 102 93.5C110 95.5 118 91.5 126 93.8C132 95.5 138 92.5 142 89.5L146 93.5C146.5 94.3 145.9 95.2 144.8 95.2H77.2C76.1 95.2 75.5 94.3 76 93.5L80 89.5Z" fill="#f8fafc" opacity="0.92" />
                <path d="M111 24L84 62C82.8 63.7 84 66 86.1 66H135.9C138 66 139.2 63.7 138 62L111 24Z" fill="#257f50" />
                <path d="M111 24L90 62H111V24Z" fill="#2f9660" opacity="0.5" />
                <path d="M89 60.5C95 64 102 62 110 64C117 65.5 124 62.5 133 60.5L137 64.3C137.5 65.1 136.9 66 135.8 66H86.2C85.1 66 84.5 65.1 85 64.3L89 60.5Z" fill="#f8fafc" opacity="0.92" />
                <path d="M94 50C103 56 117 57 128 51" stroke="#fbbf24" stroke-width="1.8" stroke-linecap="round" stroke-dasharray="2.5 3.5" opacity="0.85" />
                <path d="M86 78C100 86 122 86 137 78" stroke="#fbbf24" stroke-width="1.8" stroke-linecap="round" stroke-dasharray="2.5 3.5" opacity="0.85" />
                <path d="M78 107C97 117 125 117 144 107" stroke="#fbbf24" stroke-width="1.8" stroke-linecap="round" stroke-dasharray="2.5 3.5" opacity="0.85" />
                <circle cx="103" cy="49" r="3" fill="#e07a5f" class="seasonal-light" />
                <circle cx="119" cy="53" r="2.8" fill="#fbbf24" class="seasonal-light seasonal-light-delay-1" />
                <circle cx="95" cy="76" r="3.2" fill="#38bdf8" class="seasonal-light seasonal-light-delay-2" />
                <circle cx="112" cy="80" r="3.2" fill="#e07a5f" class="seasonal-light seasonal-light-delay-3" />
                <circle cx="128" cy="76" r="3" fill="#fde047" class="seasonal-light" />
                <circle cx="87" cy="105" r="3.4" fill="#fbbf24" class="seasonal-light seasonal-light-delay-1" />
                <circle cx="105" cy="111" r="3.5" fill="#f43f5e" class="seasonal-light seasonal-light-delay-2" />
                <circle cx="122" cy="108" r="3.2" fill="#38bdf8" class="seasonal-light seasonal-light-delay-3" />
                <circle cx="137" cy="104" r="3.3" fill="#e07a5f" class="seasonal-light seasonal-light-delay-1" />
                <g>
                    <rect x="78" y="126" width="18" height="14" rx="2.5" fill="#e07a5f" />
                    <rect x="85.5" y="126" width="3" height="14" fill="#fef3c7" />
                    <rect x="78" y="131.5" width="18" height="2.8" fill="#fef3c7" />
                    <path d="M87 126C84.5 122.5 81 123.5 83 126H87ZM87 126C89.5 122.5 93 123.5 91 126H87Z" fill="#fde68a" />
                </g>
                <g>
                    <rect x="126" y="128" width="16" height="12" rx="2.5" fill="#f59e0b" />
                    <rect x="132.7" y="128" width="2.6" height="12" fill="#dc2626" />
                    <rect x="126" y="132.7" width="16" height="2.4" fill="#dc2626" />
                    <path d="M134 128C132 125 129 125.8 130.6 128H134ZM134 128C136 125 139 125.8 137.4 128H134Z" fill="#ef4444" />
                </g>
                <path
                    d="M111 10.5L114.1 17L121.2 18L116.1 22.9L117.3 30L111 26.6L104.7 30L105.9 22.9L100.8 18L107.9 17L111 10.5Z"
                    fill="#fbbf24"
                    stroke="#fef08a"
                    stroke-width="1"
                    stroke-linejoin="round"
                    class="seasonal-star"
                />
            </g>
        </svg>
    </div>
</div>
