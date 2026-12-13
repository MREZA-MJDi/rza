if (typeof tailwind !== 'undefined') {
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Vazirmatn', 'sans-serif'],
                    hud: ['Chakra Petch', 'sans-serif'],
                    mono: ['JetBrains Mono', 'monospace'],
                },
                colors: {
                    void: '#12140f',
                    parchment: '#f4efe6',
                    limeNeon: '#c8f526',
                    orangeBlast: '#ff5e1a',
                    terracotta: '#c45d4f',
                    amberTech: '#e0a15e',
                    sageTech: '#729671',
                    greyTech: '#c4c4c4',
                }
            }
        }
    };
}
