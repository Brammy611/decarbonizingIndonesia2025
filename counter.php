<!-- Add this in the prize section -->
<div class="prize-amount">
    Rp <span id="prizeCounter">0</span>
</div>

<!-- Add this script before closing body tag -->
<script>
const counterAnimation = () => {
    const target = 7000000;
    const duration = 2000; // 2 seconds
    const step = Math.ceil(target / (duration / 16)); // 60fps
    let current = 0;
    const counter = document.getElementById('prizeCounter');

    const updateCounter = () => {
        current += step;
        if (current > target) {
            current = target;
        }
        counter.textContent = current.toLocaleString('id-ID');
        if (current < target) {
            requestAnimationFrame(updateCounter);
        }
    };

    updateCounter();
};

// Start animation when element is in viewport
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            counterAnimation();
            observer.disconnect();
        }
    });
});

observer.observe(document.querySelector('.prize-amount'));
</script>

<style>
.prize-amount {
    font-size: 2.5rem;
    font-weight: bold;
    color: var(--primary-color);
    margin: 1rem 0;
}
</style>