<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  theme: { extend: {
    colors: { berry: '#8C2F4B', 'berry-dark': '#6B2038', butter: '#F3D58A', pistachio: '#9DB58B', ink: '#2A1A20', blush: '#FBF4F5' },
    fontFamily: { display: ['"Bricolage Grotesque"', 'sans-serif'], sans: ['Figtree', 'sans-serif'] }
  } }
}
</script>
<style>
  @keyframes skeleton-shimmer {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
  }
  .skeleton-box {
    position: relative;
    background: linear-gradient(
      90deg,
      rgba(140, 47, 75, 0.08) 25%,
      rgba(243, 213, 138, 0.35) 50%,
      rgba(140, 47, 75, 0.08) 75%
    );
    background-size: 200% 100%;
    animation: skeleton-shimmer 1.4s ease-in-out infinite;
  }
  .skeleton-box .skeleton-img {
    opacity: 0;
  }
  .skeleton-box.is-loaded {
    animation: none;
    background: transparent;
    min-height: 0;
  }
  .skeleton-box.is-error {
    animation: none;
    background: rgba(243, 213, 138, 0.25);
    min-height: 0;
  }
  .skeleton-box.is-loaded .skeleton-img {
    opacity: 1;
  }
</style>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.skeleton-box img').forEach((img) => {
      if (img.complete) {
        img.closest('.skeleton-box')?.classList.add(img.naturalWidth > 0 ? 'is-loaded' : 'is-error');
      }
    });
  });
</script>
