const themeToggle = document.querySelector('.theme-toggle');

if (themeToggle) {
    themeToggle.addEventListener('click', () => {
        const isDark = document.documentElement.dataset.theme !== 'dark';

        document.documentElement.dataset.theme = isDark ? 'dark' : 'light';
        themeToggle.setAttribute('aria-pressed', String(isDark));
        themeToggle.setAttribute('aria-label', isDark ? 'Switch to light theme' : 'Switch to dark theme');
    });
}

document.querySelectorAll('[data-letter-hover]').forEach((word) => {
    const letters = Array.from(word.textContent ?? '', (character) => {
        const letter = document.createElement('span');

        letter.className = 'hover-letter';
        letter.setAttribute('aria-hidden', 'true');
        letter.textContent = character;

        return letter;
    });

    word.replaceChildren(...letters);
});

const textWalker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
const textNodes = [];

while (textWalker.nextNode()) {
    const textNode = textWalker.currentNode;

    if (
        !textNode.textContent?.trim()
        || textNode.parentElement?.closest('script, style, svg, video, iframe, textarea, select, [data-letter-hover], .hover-letter')
    ) {
        continue;
    }

    textNodes.push(textNode);
}

textNodes.forEach((textNode) => {
    const hoverText = document.createElement('span');

    hoverText.className = 'hover-copy';
    hoverText.textContent = textNode.textContent ?? '';

    textNode.replaceWith(hoverText);
});

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const catCursorFollower = document.querySelector('.cat-cursor-follower');

if (catCursorFollower && window.matchMedia('(hover: hover) and (pointer: fine)').matches && !prefersReducedMotion) {
    let pointerX = 0;
    let pointerY = 0;
    let positionUpdatePending = false;

    const updateCatPosition = () => {
        positionUpdatePending = false;
        catCursorFollower.style.setProperty('--cat-x', `${pointerX}px`);
        catCursorFollower.style.setProperty('--cat-y', `${pointerY}px`);
        catCursorFollower.classList.add('is-visible');
    };

    window.addEventListener('pointermove', (event) => {
        if (event.pointerType !== 'mouse') {
            return;
        }

        pointerX = event.clientX;
        pointerY = event.clientY;

        if (!positionUpdatePending) {
            positionUpdatePending = true;
            window.requestAnimationFrame(updateCatPosition);
        }
    }, { passive: true });

    document.documentElement.addEventListener('pointerleave', () => {
        catCursorFollower.classList.remove('is-visible');
    });

    window.addEventListener('blur', () => {
        catCursorFollower.classList.remove('is-visible');
    });
}

if ('IntersectionObserver' in window && !prefersReducedMotion) {
    const sectionObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.14 });

    document.querySelectorAll('main > section:not(.hero)').forEach((section) => {
        section.classList.add('reveal-on-scroll');
        sectionObserver.observe(section);
    });
}

document.querySelectorAll('[data-project]').forEach((button) => {
    button.addEventListener('click', () => {
        document.getElementById(button.dataset.project)?.showModal();
    });
});

document.querySelectorAll('.education-card').forEach((card) => {
    const selectCard = () => {
        document.querySelectorAll('.education-card.is-active').forEach((activeCard) => {
            activeCard.classList.remove('is-active');
            activeCard.setAttribute('aria-pressed', 'false');
        });

        card.classList.add('is-active');
        card.setAttribute('aria-pressed', 'true');
    };

    card.addEventListener('click', selectCard);
    card.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            selectCard();
        }
    });
});

const videoDialog = document.querySelector('#video-dialog');
const portfolioVideo = videoDialog?.querySelector('video');
const videoPlaybackStatus = videoDialog?.querySelector('[data-video-status]');

document.querySelectorAll('[data-dialog-open]').forEach((button) => {
    button.addEventListener('click', () => {
        const dialog = document.getElementById(button.dataset.dialogOpen);

        dialog?.showModal();

        if (dialog !== videoDialog || !portfolioVideo) {
            return;
        }

        if (videoPlaybackStatus) {
            videoPlaybackStatus.hidden = true;
            videoPlaybackStatus.textContent = '';
        }

        portfolioVideo.play().catch((error) => {
            if (error.name === 'AbortError' && !videoDialog.open) {
                return;
            }

            if (videoPlaybackStatus) {
                videoPlaybackStatus.hidden = false;
                videoPlaybackStatus.textContent = error.name === 'NotAllowedError'
                    ? 'Playback was blocked. Press the play control to start the video.'
                    : 'The intro video could not start. Please try again.';
            }

            console.error('Unable to start the intro video.', error);
        });
    });
});

document.querySelectorAll('.detail-dialog, .video-dialog').forEach((dialog) => {
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
});

portfolioVideo?.addEventListener('playing', () => {
    if (videoPlaybackStatus) {
        videoPlaybackStatus.hidden = true;
        videoPlaybackStatus.textContent = '';
    }
});

videoDialog?.addEventListener('close', () => {
    portfolioVideo?.pause();
    if (portfolioVideo) {
        portfolioVideo.currentTime = 0;
    }

    if (videoPlaybackStatus) {
        videoPlaybackStatus.hidden = true;
        videoPlaybackStatus.textContent = '';
    }
});
