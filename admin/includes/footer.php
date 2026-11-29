<?php
/**
 * Admin Panel Footer
 */
?>
    <!-- Admin Scripts -->
    <script>
        // Mobile Sidebar Toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        const adminSidebar = document.getElementById('adminSidebar');

        if (sidebarToggle && adminSidebar) {
            sidebarToggle.addEventListener('click', () => {
                adminSidebar.classList.toggle('show');
            });

            // Close on click outside
            document.addEventListener('click', (e) => {
                if (!adminSidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                    adminSidebar.classList.remove('show');
                }
            });
        }

        // Preview uploaded image or video instantly before submit
        function previewImageInput(input, previewImgId) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const previewEl = document.getElementById(previewImgId);
                if (!previewEl) return;

                const fileUrl = URL.createObjectURL(file);
                if (file.type.startsWith('video/')) {
                    if (previewEl.tagName === 'IMG') {
                        const video = document.createElement('video');
                        video.id = previewEl.id;
                        video.src = fileUrl;
                        video.className = previewEl.className;
                        video.style.cssText = previewEl.style.cssText;
                        video.autoplay = true;
                        video.muted = true;
                        video.loop = true;
                        video.controls = true;
                        previewEl.parentNode.replaceChild(video, previewEl);
                    } else {
                        previewEl.src = fileUrl;
                    }
                } else {
                    if (previewEl.tagName === 'VIDEO') {
                        const img = document.createElement('img');
                        img.id = previewEl.id;
                        img.src = fileUrl;
                        img.className = previewEl.className;
                        img.style.cssText = previewEl.style.cssText;
                        img.alt = 'Preview';
                        previewEl.parentNode.replaceChild(img, previewEl);
                    } else {
                        previewEl.src = fileUrl;
                    }
                }
            }
        }
    </script>
</body>
</html>
