let zoomLevel = 1;
          let lastDistance = null;
          let lastTap = 0;

          function openModal(src) {
            zoomLevel = 1;
            const img = document.getElementById("img01");
            img.style.transform = "none";
            img.src = src;
            document.getElementById("myModal").style.display = "flex";
          }

          function closeModal() {
            document.getElementById("myModal").style.display = "none";
            zoomLevel = 1;
            const img = document.getElementById("img01");
            img.style.transform = "none";
          }

          window.openModal = openModal;
          window.closeModal = closeModal;

        document.addEventListener('DOMContentLoaded', function () {
            function attachZoomListeners() {
                const img = document.getElementById("img01");
                if (!img) return;

                // Remove previous listeners to avoid stacking
                img.onwheel = null;
                img.ontouchmove = null;
                img.ontouchend = null;
                img.ondblclick = null;

                // ZOOM with mouse wheel
                img.addEventListener('wheel', function (e) {
                    e.preventDefault();
                    const zoomStep = 0.12;
                    if (e.deltaY < 0) {
                        zoomLevel += zoomStep;
                    } else {
                        zoomLevel -= zoomStep;
                    }
                    zoomLevel = Math.min(Math.max(zoomLevel, 1), 5);
                    img.style.transform = `scale(${zoomLevel})`;
                }, { passive: false });

                // Pinch zoom for touch devices
                img.addEventListener('touchmove', function (e) {
                    if (e.touches.length === 2) {
                        e.preventDefault();
                        const dx = e.touches[0].clientX - e.touches[1].clientX;
                        const dy = e.touches[0].clientY - e.touches[1].clientY;
                        const distance = Math.sqrt(dx * dx + dy * dy);
                        if (lastDistance) {
                            let delta = distance - lastDistance;
                            zoomLevel += delta * 0.004;
                            zoomLevel = Math.min(Math.max(zoomLevel, 1), 5);
                            img.style.transform = `scale(${zoomLevel})`;
                        }
                        lastDistance = distance;
                    }
                }, { passive: false });

                img.addEventListener('touchend', function (e) {
                    if (e.touches.length < 2) lastDistance = null;
                    // Double tap to reset zoom - REMOVED
                });

                // Double click to reset zoom (optional, currently not implemented)
                img.addEventListener('dblclick', function () {
                    zoomLevel = 1;
                    img.style.transform = "none";
                });
            }

            // Patch openModal to re-attach listeners
            const originalOpenModal = window.openModal;
            window.openModal = function(src) {
                originalOpenModal(src);
                setTimeout(attachZoomListeners, 10);
            };

            // Attach if img01 is already present
            attachZoomListeners();

            // Close modal if click outside image
            window.onclick = function (event) {
                var modal = document.getElementById('myModal');
                if (event.target === modal) {
                    closeModal();
                }
            };
        });
