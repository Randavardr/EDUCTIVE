/**
 * EDUCTIVE Chibi Pixel Renderer (48x56 virtual canvas)
 * Renders an expressive, well-proportioned pixel-art chibi character
 * with 8 hairstyles, idle/walk/jump animations, and calm color-balanced outfits.
 */
(function (global) {
    'use strict';

    const OUTLINE = '#1E293B';
    const CHEEK = '#F9A8B4';

    const SHIRT_PALETTES = {
        shirt_eductive: { main: '#EAB308', shade: '#CA8A04', accent: '#3B82A6' },
        shirt_insang:   { main: '#D95D88', shade: '#B03A64', accent: '#F3D26B' },
        shirt_sailor:   { main: '#3B82A6', shade: '#2A6382', accent: '#F1F5F9' },
        shirt_explorer: { main: '#3D9970', shade: '#2A7252', accent: '#EAB308' },
        shirt_rainbow:  { main: '#D96868', shade: '#B84A4A', accent: '#EAB308' },
        shirt_star:     { main: '#6366AE', shade: '#484B8C', accent: '#F3D26B' },
        shirt_dino:     { main: '#4A9C72', shade: '#337754', accent: '#BFD98C' },
        shirt_overall:  { main: '#F1F5F9', shade: '#CBD5E1', accent: '#4876B5' },
    };

    const PANTS_PALETTES = {
        pants_sunny:  { main: '#3B6CB0', shade: '#2B5187' },
        pants_khaki:  { main: '#B87C3B', shade: '#915F29' },
        pants_coral:  { main: '#D15B6F', shade: '#A63E50' },
        pants_mint:   { main: '#398A68', shade: '#27694D' },
        pants_denim:  { main: '#3B485E', shade: '#273142' },
        pants_violet: { main: '#7459A8', shade: '#563F85' },
        pants_skirt:  { main: '#D45E89', shade: '#AD4168', isSkirt: true },
    };

    const SHOE_PALETTES = {
        shoes_red:    { main: '#D65A5A', shade: '#A83E3E', sole: '#F1F5F9' },
        shoes_white:  { main: '#E2E8F0', shade: '#CBD5E1', sole: '#94A3B8' },
        shoes_sandal: { main: '#3B8CA6', shade: '#296A80', sole: '#E9D681' },
        shoes_boots:  { main: '#8A5026', shade: '#663817', sole: '#3E220D' },
        shoes_yellow: { main: '#D9A026', shade: '#B07D15', sole: '#F1F5F9' },
        shoes_mint:   { main: '#3D9970', shade: '#2A7252', sole: '#F1F5F9' },
        shoes_violet: { main: '#7B61AD', shade: '#5A438A', sole: '#F3D26B' },
    };

    function shadeColor(hex, percent) {
        const clean = (hex || '#FFD4B2').replace('#', '');
        const num = parseInt(clean, 16);
        if (Number.isNaN(num)) return '#E8B490';
        const r = Math.min(255, Math.max(0, ((num >> 16) & 255) + percent));
        const g = Math.min(255, Math.max(0, ((num >> 8) & 255) + percent));
        const b = Math.min(255, Math.max(0, (num & 255) + percent));
        return '#' + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1);
    }

    function px(ctx, x, y, w, h, color) {
        ctx.fillStyle = color;
        ctx.fillRect(Math.round(x), Math.round(y), Math.round(w), Math.round(h));
    }

    function drawBackHair(ctx, hairStyle, hairDark, hairLight, headY) {
        // Base rounded top-head silhouette
        px(ctx, 14, headY, 20, 2, OUTLINE);
        px(ctx, 12, headY + 2, 24, 2, OUTLINE);
        px(ctx, 11, headY + 4, 26, 15, OUTLINE);
        px(ctx, 13, headY + 19, 22, 3, OUTLINE);

        if (hairStyle === 'hair_spiky') {
            px(ctx, 17, headY - 3, 4, 4, OUTLINE);
            px(ctx, 23, headY - 4, 4, 5, OUTLINE);
            px(ctx, 28, headY - 2, 4, 3, OUTLINE);
            px(ctx, 18, headY - 2, 2, 3, hairDark);
            px(ctx, 24, headY - 3, 2, 4, hairDark);
            px(ctx, 29, headY - 1, 2, 2, hairDark);
        } else if (hairStyle === 'hair_curly') {
            px(ctx, 10, headY + 2, 28, 16, OUTLINE);
            px(ctx, 12, headY - 1, 24, 4, OUTLINE);
            px(ctx, 11, headY + 3, 26, 14, hairDark);
            px(ctx, 13, headY, 22, 4, hairDark);
        } else if (hairStyle === 'hair_bob') {
            px(ctx, 10, headY + 7, 28, 17, OUTLINE);
            px(ctx, 11, headY + 8, 26, 15, hairDark);
        } else if (hairStyle === 'hair_pigtails') {
            // Left & right twin tails
            px(ctx, 5, headY + 9, 6, 13, OUTLINE);
            px(ctx, 37, headY + 9, 6, 13, OUTLINE);
            px(ctx, 6, headY + 10, 4, 11, hairDark);
            px(ctx, 38, headY + 10, 4, 11, hairDark);
            px(ctx, 7, headY + 11, 2, 6, hairLight);
            px(ctx, 39, headY + 11, 2, 6, hairLight);
            // Cute hair ties
            px(ctx, 10, headY + 9, 2, 3, '#D95D88');
            px(ctx, 36, headY + 9, 2, 3, '#D95D88');
        } else if (hairStyle === 'hair_ponytail') {
            // High side-back ponytail visible on top-right
            px(ctx, 31, headY - 1, 7, 5, OUTLINE);
            px(ctx, 35, headY + 4, 6, 14, OUTLINE);
            px(ctx, 32, headY, 5, 4, hairDark);
            px(ctx, 36, headY + 4, 4, 13, hairDark);
            px(ctx, 37, headY + 5, 2, 7, hairLight);
            px(ctx, 31, headY + 1, 2, 3, '#EAB308');
        } else if (hairStyle === 'hair_long') {
            px(ctx, 10, headY + 6, 28, 25, OUTLINE);
            px(ctx, 11, headY + 7, 26, 23, hairDark);
            px(ctx, 12, headY + 18, 4, 10, hairLight);
            px(ctx, 32, headY + 18, 4, 10, hairLight);
        }

        // Standard top hair fill + soft highlight
        px(ctx, 14, headY + 2, 20, 17, hairDark);
        px(ctx, 12, headY + 4, 24, 14, hairDark);
        px(ctx, 16, headY + 3, 16, 3, hairLight);
        px(ctx, 14, headY + 5, 4, 2, hairLight);
    }

    function drawFrontBangs(ctx, hairStyle, hairDark, hairLight, headY) {
        px(ctx, 13, headY + 5, 22, 4, hairDark);
        px(ctx, 13, headY + 8, 3, 6, hairDark);
        px(ctx, 32, headY + 8, 3, 6, hairDark);

        if (hairStyle === 'hair_sidepart') {
            px(ctx, 15, headY + 8, 8, 2, hairDark);
            px(ctx, 27, headY + 8, 5, 3, hairDark);
            px(ctx, 18, headY + 6, 5, 2, hairLight);
        } else if (hairStyle === 'hair_bob' || hairStyle === 'hair_long') {
            px(ctx, 16, headY + 8, 16, 2, hairDark);
            px(ctx, 13, headY + 12, 3, 10, hairDark);
            px(ctx, 32, headY + 12, 3, 10, hairDark);
            px(ctx, 20, headY + 6, 6, 2, hairLight);
        } else if (hairStyle === 'hair_curly') {
            px(ctx, 15, headY + 8, 4, 3, hairDark);
            px(ctx, 21, headY + 8, 5, 3, hairDark);
            px(ctx, 28, headY + 8, 5, 3, hairDark);
        } else {
            px(ctx, 17, headY + 8, 4, 2, hairDark);
            px(ctx, 26, headY + 8, 4, 2, hairDark);
            px(ctx, 22, headY + 7, 3, 2, hairLight);
        }
    }

    function drawHat(ctx, hatCode, headY) {
        if (!hatCode || hatCode === 'hat_none') return;

        if (hatCode === 'hat_chef') {
            px(ctx, 14, headY - 9, 20, 7, OUTLINE);
            px(ctx, 12, headY - 7, 24, 5, OUTLINE);
            px(ctx, 15, headY - 8, 18, 6, '#F8FAFC');
            px(ctx, 13, headY - 6, 22, 4, '#F8FAFC');
            px(ctx, 16, headY - 2, 16, 4, '#CBD5E1');
        } else if (hatCode === 'hat_cap') {
            px(ctx, 14, headY - 5, 20, 6, OUTLINE);
            px(ctx, 15, headY - 4, 18, 5, '#3B82A6');
            px(ctx, 15, headY - 4, 18, 2, '#60A3C4');
            px(ctx, 25, headY - 1, 12, 3, '#265B78');
            px(ctx, 21, headY - 3, 6, 2, '#EAB308');
        } else if (hatCode === 'hat_crown') {
            px(ctx, 14, headY - 4, 20, 5, OUTLINE);
            px(ctx, 14, headY - 8, 4, 4, OUTLINE);
            px(ctx, 22, headY - 10, 4, 6, OUTLINE);
            px(ctx, 30, headY - 8, 4, 4, OUTLINE);
            px(ctx, 15, headY - 3, 18, 4, '#EAB308');
            px(ctx, 15, headY - 7, 2, 4, '#EAB308');
            px(ctx, 23, headY - 9, 2, 6, '#EAB308');
            px(ctx, 31, headY - 7, 2, 4, '#EAB308');
            px(ctx, 23, headY - 3, 2, 2, '#D95D88');
            px(ctx, 17, headY - 2, 2, 1, '#60A3C4');
            px(ctx, 29, headY - 2, 2, 1, '#60A3C4');
        } else if (hatCode === 'hat_sun') {
            px(ctx, 8, headY - 2, 32, 3, OUTLINE);
            px(ctx, 9, headY - 1, 30, 2, '#D99B26');
            px(ctx, 14, headY - 7, 20, 6, OUTLINE);
            px(ctx, 15, headY - 6, 18, 5, '#EAB308');
            px(ctx, 15, headY - 3, 18, 2, '#D95D88');
        } else if (hatCode === 'hat_cat') {
            px(ctx, 13, headY, 22, 2, '#D95D88');
            px(ctx, 13, headY - 6, 6, 6, OUTLINE);
            px(ctx, 29, headY - 6, 6, 6, OUTLINE);
            px(ctx, 14, headY - 5, 4, 5, '#D95D88');
            px(ctx, 30, headY - 5, 4, 5, '#D95D88');
            px(ctx, 15, headY - 4, 2, 3, '#FBCFE8');
            px(ctx, 31, headY - 4, 2, 3, '#FBCFE8');
        } else if (hatCode === 'hat_propeller') {
            px(ctx, 14, headY - 4, 20, 5, OUTLINE);
            px(ctx, 15, headY - 3, 9, 4, '#D65A5A');
            px(ctx, 24, headY - 3, 9, 4, '#3B82A6');
            px(ctx, 23, headY - 8, 2, 4, '#64748B');
            px(ctx, 17, headY - 9, 14, 2, '#EAB308');
        } else if (hatCode === 'hat_explorer') {
            px(ctx, 9, headY - 2, 30, 3, OUTLINE);
            px(ctx, 10, headY - 1, 28, 2, '#9E6822');
            px(ctx, 14, headY - 7, 20, 6, OUTLINE);
            px(ctx, 15, headY - 6, 18, 5, '#BD8335');
            px(ctx, 15, headY - 3, 18, 2, '#2A7252');
        }
    }

    function drawChibiFrame(ctx, config, state, frame, scaleX, scaleY) {
        ctx.save();
        ctx.imageSmoothingEnabled = false;
        ctx.clearRect(0, 0, ctx.canvas.width, ctx.canvas.height);

        const skin = config.skin_tone || '#FFD4B2';
        const skinShade = shadeColor(skin, -20);
        const hairDark = config.hair_color || '#3B2F2F';
        const hairLight = shadeColor(hairDark, 26);
        const hairStyle = config.hair_style || 'hair_short';

        const shirt = SHIRT_PALETTES[config.shirt_code] || SHIRT_PALETTES.shirt_eductive;
        const pants = PANTS_PALETTES[config.pants_code] || PANTS_PALETTES.pants_sunny;
        const shoes = SHOE_PALETTES[config.shoes_code] || SHOE_PALETTES.shoes_red;

        let bobY = 0;
        let leftLegOff = 0;
        let rightLegOff = 0;
        let leftArmY = 0;
        let rightArmY = 0;
        let blink = false;
        let happyFace = false;

        if (state === 'idle') {
            bobY = (frame % 4 === 2) ? 1 : 0;
            blink = (frame % 14 === 13);
        } else if (state === 'walk') {
            const step = frame % 4;
            bobY = (step % 2 === 1) ? -1 : 0;
            leftLegOff = (step === 1) ? -2 : (step === 3 ? 1 : 0);
            rightLegOff = (step === 3) ? -2 : (step === 1 ? 1 : 0);
            leftArmY = (step === 1) ? -2 : 0;
            rightArmY = (step === 3) ? -2 : 0;
        } else if (state === 'jump') {
            const j = frame % 4;
            bobY = (j === 1 || j === 2) ? -5 : -1;
            leftArmY = -5;
            rightArmY = -5;
            happyFace = true;
        }

        ctx.scale(scaleX, scaleY);

        const shadowW = state === 'jump' && bobY < -2 ? 18 : 24;
        px(ctx, 24 - shadowW / 2, 52, shadowW, 3, 'rgba(15, 23, 42, 0.16)');

        const headY = 10 + bobY;
        const bodyY = 32 + bobY;

        // Back hair layer
        drawBackHair(ctx, hairStyle, hairDark, hairLight, headY);

        // Ears
        px(ctx, 10, headY + 11, 2, 5, OUTLINE);
        px(ctx, 36, headY + 11, 2, 5, OUTLINE);
        px(ctx, 11, headY + 12, 2, 3, skinShade);
        px(ctx, 35, headY + 12, 2, 3, skinShade);

        // Face
        px(ctx, 14, headY + 7, 20, 12, skin);
        px(ctx, 16, headY + 19, 16, 2, skin);
        px(ctx, 18, headY + 20, 12, 1, skinShade);

        // Front bangs & side hair
        drawFrontBangs(ctx, hairStyle, hairDark, hairLight, headY);

        // Eyes & expression
        if (blink) {
            px(ctx, 16, headY + 13, 5, 1, OUTLINE);
            px(ctx, 27, headY + 13, 5, 1, OUTLINE);
            px(ctx, 22, headY + 17, 4, 1, '#D14B68');
        } else if (happyFace) {
            px(ctx, 16, headY + 12, 5, 1, OUTLINE);
            px(ctx, 15, headY + 13, 2, 1, OUTLINE);
            px(ctx, 20, headY + 13, 2, 1, OUTLINE);
            px(ctx, 27, headY + 12, 5, 1, OUTLINE);
            px(ctx, 26, headY + 13, 2, 1, OUTLINE);
            px(ctx, 31, headY + 13, 2, 1, OUTLINE);
            px(ctx, 22, headY + 17, 4, 2, '#D14B68');
        } else {
            px(ctx, 16, headY + 11, 4, 5, OUTLINE);
            px(ctx, 28, headY + 11, 4, 5, OUTLINE);
            px(ctx, 17, headY + 11, 2, 2, '#FFFFFF');
            px(ctx, 29, headY + 11, 2, 2, '#FFFFFF');
            px(ctx, 18, headY + 14, 1, 1, '#93C5FD');
            px(ctx, 30, headY + 14, 1, 1, '#93C5FD');
            px(ctx, 22, headY + 17, 4, 1, '#D14B68');
            px(ctx, 21, headY + 16, 1, 1, '#D14B68');
            px(ctx, 26, headY + 16, 1, 1, '#D14B68');
        }
        px(ctx, 14, headY + 15, 3, 2, CHEEK);
        px(ctx, 31, headY + 15, 3, 2, CHEEK);

        // Hat layer
        drawHat(ctx, config.hat_code, headY);

        // Arms
        px(ctx, 10, bodyY + 1 + leftArmY, 4, 8, OUTLINE);
        px(ctx, 11, bodyY + 2 + leftArmY, 3, 5, shirt.shade);
        px(ctx, 11, bodyY + 7 + leftArmY, 3, 2, skin);

        px(ctx, 34, bodyY + 1 + rightArmY, 4, 8, OUTLINE);
        px(ctx, 34, bodyY + 2 + rightArmY, 3, 5, shirt.shade);
        px(ctx, 34, bodyY + 7 + rightArmY, 3, 2, skin);

        // Torso / Shirt
        px(ctx, 14, bodyY, 20, 10, OUTLINE);
        px(ctx, 15, bodyY + 1, 18, 8, shirt.main);
        px(ctx, 15, bodyY + 7, 18, 2, shirt.shade);
        px(ctx, 21, bodyY, 6, 2, skinShade);

        if (config.shirt_code === 'shirt_insang') {
            px(ctx, 17, bodyY + 2, 4, 4, shirt.accent);
            px(ctx, 27, bodyY + 2, 4, 4, shirt.accent);
            px(ctx, 21, bodyY + 3, 6, 2, '#FFFFFF');
        } else if (config.shirt_code === 'shirt_sailor') {
            px(ctx, 17, bodyY + 1, 14, 2, shirt.accent);
            px(ctx, 22, bodyY + 3, 4, 3, '#D65A5A');
        } else if (config.shirt_code === 'shirt_explorer') {
            px(ctx, 17, bodyY + 2, 4, 4, shirt.accent);
            px(ctx, 27, bodyY + 2, 4, 4, shirt.accent);
            px(ctx, 23, bodyY + 1, 2, 7, '#1E5B41');
        } else if (config.shirt_code === 'shirt_rainbow') {
            px(ctx, 15, bodyY + 3, 18, 2, '#EAB308');
            px(ctx, 15, bodyY + 5, 18, 2, '#3D9970');
            px(ctx, 15, bodyY + 7, 18, 2, '#3B82A6');
        } else if (config.shirt_code === 'shirt_star') {
            px(ctx, 22, bodyY + 2, 4, 5, shirt.accent);
            px(ctx, 20, bodyY + 4, 8, 2, shirt.accent);
        } else if (config.shirt_code === 'shirt_dino') {
            px(ctx, 19, bodyY + 3, 10, 4, shirt.accent);
            px(ctx, 21, bodyY + 4, 2, 2, '#2A7252');
            px(ctx, 25, bodyY + 4, 2, 2, '#2A7252');
        } else if (config.shirt_code === 'shirt_overall') {
            px(ctx, 17, bodyY + 1, 3, 8, shirt.accent);
            px(ctx, 28, bodyY + 1, 3, 8, shirt.accent);
            px(ctx, 17, bodyY + 5, 14, 4, shirt.accent);
            px(ctx, 18, bodyY + 5, 2, 1, '#EAB308');
            px(ctx, 28, bodyY + 5, 2, 1, '#EAB308');
        } else {
            px(ctx, 20, bodyY + 3, 8, 4, shirt.accent);
            px(ctx, 22, bodyY + 4, 4, 2, '#FFFFFF');
        }

        // Pants / Skirt
        if (pants.isSkirt) {
            px(ctx, 14, bodyY + 9, 20, 6, OUTLINE);
            px(ctx, 15, bodyY + 10, 18, 4, pants.main);
            px(ctx, 18, bodyY + 10, 2, 4, pants.shade);
            px(ctx, 23, bodyY + 10, 2, 4, pants.shade);
            px(ctx, 28, bodyY + 10, 2, 4, pants.shade);
            px(ctx, 17, bodyY + 15 + leftLegOff, 5, 3, skinShade);
            px(ctx, 26, bodyY + 15 + rightLegOff, 5, 3, skinShade);
        } else {
            px(ctx, 15, bodyY + 9, 18, 4, OUTLINE);
            px(ctx, 16, bodyY + 10, 16, 3, pants.shade);
            px(ctx, 15, bodyY + 12 + leftLegOff, 7, 6, OUTLINE);
            px(ctx, 16, bodyY + 12 + leftLegOff, 5, 5, pants.main);
            px(ctx, 26, bodyY + 12 + rightLegOff, 7, 6, OUTLINE);
            px(ctx, 27, bodyY + 12 + rightLegOff, 5, 5, pants.main);
        }

        // Shoes
        px(ctx, 14, bodyY + 17 + leftLegOff, 9, 4, OUTLINE);
        px(ctx, 15, bodyY + 18 + leftLegOff, 7, 2, shoes.main);
        px(ctx, 15, bodyY + 20 + leftLegOff, 7, 1, shoes.sole);

        px(ctx, 25, bodyY + 17 + rightLegOff, 9, 4, OUTLINE);
        px(ctx, 26, bodyY + 18 + rightLegOff, 7, 2, shoes.main);
        px(ctx, 26, bodyY + 20 + rightLegOff, 7, 1, shoes.sole);

        if (state === 'jump') {
            const sparkle = frame % 2 === 0 ? '#EAB308' : '#60A3C4';
            px(ctx, 4, 8, 3, 3, sparkle);
            px(ctx, 41, 10, 3, 3, sparkle);
            px(ctx, 6, 24, 2, 2, '#D95D88');
            px(ctx, 40, 22, 2, 2, '#3D9970');
        }

        ctx.restore();
    }

    class ChibiSpriteInstance {
        constructor(canvas, config, options = {}) {
            this.canvas = canvas;
            this.ctx = canvas.getContext('2d');
            this.config = Object.assign({
                gender: 'boy',
                hat_code: 'hat_none',
                hair_style: 'hair_short',
                hair_color: '#3B2F2F',
                shirt_code: 'shirt_eductive',
                pants_code: 'pants_sunny',
                shoes_code: 'shoes_red',
                skin_tone: '#FFD4B2',
            }, config || {});
            this.state = options.state || 'idle';
            this.scaleX = canvas.width / 48;
            this.scaleY = canvas.height / 56;
            this.roam = Boolean(options.roam);
            this.frame = 0;
            this.roamPos = 0;
            this.roamDir = 1;
            this.timer = null;

            this.start();
        }

        setConfig(newConfig) {
            Object.assign(this.config, newConfig || {});
            this.render();
        }

        setState(newState) {
            this.state = newState;
            this.render();
        }

        celebrate(durationMs = 2000) {
            const prev = this.state;
            this.state = 'jump';
            this.render();
            setTimeout(() => {
                this.state = prev === 'jump' ? 'idle' : prev;
                this.render();
            }, durationMs);
        }

        render() {
            drawChibiFrame(this.ctx, this.config, this.state, this.frame, this.scaleX, this.scaleY);
        }

        start() {
            if (this.timer) clearInterval(this.timer);
            this.render();
            this.timer = setInterval(() => {
                this.frame++;
                if (this.roam && this.state === 'walk') {
                    this.roamPos += this.roamDir * 5;
                    if (this.roamPos > 30 || this.roamPos < -30) {
                        this.roamDir *= -1;
                    }
                    this.canvas.style.transform = `translateX(${this.roamPos}px) scaleX(${this.roamDir})`;
                } else if (this.roam) {
                    this.canvas.style.transform = 'translateX(0px) scaleX(1)';
                }
                this.render();
            }, 220);
        }

        destroy() {
            if (this.timer) clearInterval(this.timer);
        }
    }

    global.EductiveChibi = {
        mount(canvasOrId, config, options) {
            const el = typeof canvasOrId === 'string' ? document.getElementById(canvasOrId) : canvasOrId;
            if (!el) return null;
            return new ChibiSpriteInstance(el, config, options);
        },
        drawStatic(canvas, config) {
            const ctx = canvas.getContext('2d');
            drawChibiFrame(ctx, config, 'idle', 0, canvas.width / 48, canvas.height / 56);
        }
    };
})(window);
