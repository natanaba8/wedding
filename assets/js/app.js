(function () {
    'use strict';

    var S = (window.I18N && window.I18N.strings) || {};

    /* ---------- Countdown ---------- */
    var cd = document.querySelector('[data-countdown]');
    if (cd) {
        var target = new Date(cd.getAttribute('data-countdown')).getTime();
        var pad = function (n) { return String(n).padStart(2, '0'); };
        var timer = null;
        var tick = function () {
            var diff = target - Date.now();
            if (isNaN(target)) { cd.style.display = 'none'; return; }
            if (diff <= 0) {
                cd.outerHTML = '<p class="countdown-done">' + (S.countdown_done || '') + '</p>';
                clearInterval(timer);
                return;
            }
            cd.querySelector('[data-d]').textContent = Math.floor(diff / 86400000);
            cd.querySelector('[data-h]').textContent = pad(Math.floor(diff / 3600000) % 24);
            cd.querySelector('[data-m]').textContent = pad(Math.floor(diff / 60000) % 60);
            cd.querySelector('[data-s]').textContent = pad(Math.floor(diff / 1000) % 60);
        };
        timer = setInterval(tick, 1000);
        tick();
    }

    /* ---------- RSVP modal ---------- */
    var modal = document.getElementById('rsvp-modal');
    var form = document.getElementById('rsvp-form');
    if (modal && form) {
        var errorBox = form.querySelector('.form-error');
        var submitBtn = form.querySelector('button[type="submit"]');
        var firstInput = form.querySelector('input[name="name"]');
        var submitLabel = submitBtn.textContent;

        var openModal = function () {
            modal.hidden = false;
            document.body.style.overflow = 'hidden';
            setTimeout(function () { firstInput.focus(); }, 50);
        };
        var closeModal = function () {
            modal.hidden = true;
            document.body.style.overflow = '';
        };
        var showError = function (msg) {
            errorBox.textContent = msg;
            errorBox.hidden = false;
        };

        document.querySelectorAll('[data-open-rsvp]').forEach(function (btn) {
            btn.addEventListener('click', openModal);
        });

        // Phone: digits only, with an optional leading "+" for the country code.
        var phoneInput = form.elements.namedItem('phone');
        phoneInput.addEventListener('input', function () {
            var v = phoneInput.value;
            phoneInput.value = (v.charAt(0) === '+' ? '+' : '') + v.replace(/\D/g, '');
        });
        modal.querySelectorAll('[data-close]').forEach(function (btn) {
            btn.addEventListener('click', closeModal);
        });
        modal.addEventListener('click', function (e) {
            if (e.target === modal) { closeModal(); }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.hidden) { closeModal(); }
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            errorBox.hidden = true;

            // form.name is the form's own property, so read the inputs through form.elements
            var name = form.elements.namedItem('name').value.trim();
            var phone = form.elements.namedItem('phone').value.trim();
            if (name.length < 2) { return showError(S.err_name); }
            if (!/^\+?\d{8,15}$/.test(phone)) { return showError(S.err_phone); }

            submitBtn.disabled = true;
            submitBtn.textContent = S.please_wait;

            var reset = function () {
                submitBtn.disabled = false;
                submitBtn.textContent = submitLabel;
            };

            fetch(form.getAttribute('action'), {
                method: 'POST',
                body: new FormData(form),
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            })
                .then(function (res) {
                    return res.json().catch(function () { return { ok: false, error: S.err_generic }; });
                })
                .then(function (data) {
                    if (data.ok && data.redirect) {
                        window.location.href = data.redirect;
                        return;
                    }
                    showError(data.error || S.err_generic);
                    reset();
                })
                .catch(function () {
                    showError(S.err_network);
                    reset();
                });
        });
    }

    /* ---------- QR pass (ticket page) ---------- */
    var passSection = document.getElementById('pass');
    var qrBox = document.getElementById('qr-box');
    if (passSection && qrBox && window.PASS_QR_TEXT && typeof QRCode !== 'undefined') {
        new QRCode(qrBox, {
            text: window.PASS_QR_TEXT,
            width: 220,
            height: 220,
            colorDark: '#0d4a3d',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });

        var downloadBtn = document.getElementById('download-pass');
        var statusBox = document.getElementById('status-box');
        var statusText = document.getElementById('status-text');

        var markConfirmed = function () {
            statusBox.className = 'status-box status-ok';
            statusBox.querySelector('.status-icon').textContent = '✓';
            statusText.textContent = S.status_confirmed;
            downloadBtn.textContent = S.download_again;
        };

        var recordDownload = function () {
            var body = new URLSearchParams();
            body.append('token', passSection.getAttribute('data-token'));
            fetch(passSection.getAttribute('data-endpoint'), {
                method: 'POST',
                body: body,
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            })
                .then(function (res) { return res.json(); })
                .then(function (data) { if (data.ok) { markConfirmed(); } })
                .catch(function () { /* the pass still downloaded; try again later */ });
        };

        // Shrinks the font until the text fits the width.
        var fitText = function (ctx, text, maxWidth, size, weight, family, x, y) {
            var s = size;
            ctx.font = (weight ? weight + ' ' : '') + s + 'px ' + family;
            while (ctx.measureText(text).width > maxWidth && s > 18) {
                s -= 2;
                ctx.font = (weight ? weight + ' ' : '') + s + 'px ' + family;
            }
            ctx.fillText(text, x, y);
        };

        var buildPassImage = function () {
            var W = 900;
            var names = [passSection.getAttribute('data-guest')]
                .concat((passSection.getAttribute('data-companions') || '')
                    .split('\n')
                    .map(function (n) { return n.trim(); })
                    .filter(function (n) { return n !== ''; }));

            // Layout: the height grows with the number of names.
            var namesTop = 370;
            var lineH = 52;
            var afterNames = namesTop + names.length * lineH + 20;
            var qrSize = 380;
            var qrTop = afterNames + 110;
            var H = qrTop + qrSize + 270;

            var c = document.createElement('canvas');
            c.width = W; c.height = H;
            var ctx = c.getContext('2d');
            var fontStack = '"Cormorant Garamond", "Noto Sans Ethiopic", Georgia, serif';

            // background and header
            ctx.fillStyle = '#fffdf7';
            ctx.fillRect(0, 0, W, H);
            ctx.fillStyle = '#0d4a3d';
            ctx.fillRect(0, 0, W, 330);

            // gold frame
            ctx.strokeStyle = '#c9a24a';
            ctx.lineWidth = 4;
            ctx.strokeRect(24, 24, W - 48, H - 48);

            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';

            ctx.fillStyle = '#e2c77e';
            ctx.font = '44px Amiri, serif';
            ctx.fillText('بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ', W / 2, 90);

            ctx.fillStyle = '#ffffff';
            fitText(ctx, passSection.getAttribute('data-couple'), W - 120, 58, 'bold', fontStack, W / 2, 190);

            ctx.fillStyle = '#e2c77e';
            ctx.font = 'bold 26px ' + fontStack;
            ctx.fillText(S.pass_canvas_title || 'ENTRY PASS', W / 2, 270);

            // attending names
            ctx.fillStyle = '#66766f';
            ctx.font = '24px ' + fontStack;
            ctx.fillText(S.pass_attending || 'Attending', W / 2, 330 + 26);

            ctx.fillStyle = '#0d4a3d';
            names.forEach(function (n, i) {
                fitText(ctx, n, W - 120, i === 0 ? 46 : 38, i === 0 ? 'bold' : '', fontStack,
                    W / 2, namesTop + i * lineH + lineH / 2);
            });

            // date and venue
            ctx.fillStyle = '#1f2d28';
            fitText(ctx, passSection.getAttribute('data-date') || '', W - 120, 28, '', fontStack, W / 2, afterNames + 30);
            fitText(ctx, passSection.getAttribute('data-venue') || '', W - 120, 28, 'bold', fontStack, W / 2, afterNames + 72);

            // QR code
            var qrSrc = qrBox.querySelector('canvas') || qrBox.querySelector('img');
            var x = (W - qrSize) / 2, y = qrTop;
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(x - 20, y - 20, qrSize + 40, qrSize + 40);
            ctx.strokeStyle = '#e7dcc0';
            ctx.lineWidth = 2;
            ctx.strokeRect(x - 20, y - 20, qrSize + 40, qrSize + 40);
            if (qrSrc) { ctx.drawImage(qrSrc, x, y, qrSize, qrSize); }

            var qrBottom = qrTop + qrSize;
            // Caption: phone number, note, then the single-use notice in Amharic and English.
            ctx.fillStyle = '#1f2d28';
            fitText(ctx, passSection.getAttribute('data-phone') || '', W - 120, 30, 'bold', fontStack, W / 2, qrBottom + 62);

            ctx.fillStyle = '#66766f';
            ctx.font = '26px ' + fontStack;
            ctx.fillText(S.pass_canvas_note || 'Scan at the entrance', W / 2, qrBottom + 108);

            ctx.fillStyle = '#9a1b1b';
            fitText(ctx, S.pass_one_am || '', W - 120, 30, 'bold', fontStack, W / 2, qrBottom + 160);
            fitText(ctx, S.pass_one_en || '', W - 120, 30, 'bold', fontStack, W / 2, qrBottom + 206);
            return c;
        };

        downloadBtn.addEventListener('click', function () {
            var go = function () {
                var canvas = buildPassImage();
                var a = document.createElement('a');
                a.href = canvas.toDataURL('image/png');
                a.download = 'entry-pass-' + (passSection.getAttribute('data-guest') || 'guest')
                    .replace(/[^\p{L}\p{N}]+/gu, '-').replace(/^-|-$/g, '') + '.png';
                document.body.appendChild(a);
                a.click();
                a.remove();
                recordDownload();
            };
            // Make sure the fonts are ready before drawing text on the image.
            if (document.fonts && document.fonts.load) {
                Promise.all([
                    document.fonts.load('44px Amiri'),
                    document.fonts.load('bold 40px "Cormorant Garamond"'),
                    document.fonts.load('40px "Noto Sans Ethiopic"')
                ]).then(go, go);
            } else {
                go();
            }
        });
    }

    /* ---------- Confirm dangerous actions (admin) ---------- */
    document.querySelectorAll('form[data-confirm]').forEach(function (f) {
        f.addEventListener('submit', function (e) {
            if (!window.confirm(f.getAttribute('data-confirm'))) { e.preventDefault(); }
        });
    });

    /* ---------- Copy buttons (admin) ---------- */
    document.querySelectorAll('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var text = btn.getAttribute('data-copy');
            var done = function () {
                var old = btn.textContent;
                btn.textContent = 'Copied!';
                setTimeout(function () { btn.textContent = old; }, 1500);
            };
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text).then(done, function () {});
            } else {
                var ta = document.createElement('textarea');
                ta.value = text;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                ta.remove();
                done();
            }
        });
    });
})();
