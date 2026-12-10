document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    const player = document.getElementById(
        'campusbite-video-player'
    );

    const button = document.getElementById(
        'campusbite-video-play'
    );

    if (!player || !button) return;

    button.addEventListener('click', () => {
        const iframe = document.createElement('iframe');

        iframe.className = 'product-video';

        iframe.src =
            'https://www.youtube.com/embed/zDxW95100Hg?autoplay=1';

        iframe.title = 'Video giới thiệu món ăn';

        iframe.width = '560';
        iframe.height = '315';

        iframe.allow =
            'accelerometer; autoplay; encrypted-media; ' +
            'gyroscope; picture-in-picture; web-share';

        iframe.referrerPolicy =
            'strict-origin-when-cross-origin';

        iframe.allowFullscreen = true;

        player.replaceChildren(iframe);

        iframe.focus();
    }, { once: true });
});
