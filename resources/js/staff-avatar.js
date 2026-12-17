import Cropper from 'cropperjs';
import 'cropperjs/dist/cropper.css';

const MAX_FILE_SIZE = 1024 * 1024;
const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
const OUTPUT_SIZE = 512;

document.addEventListener('alpine:init', () => {
    window.Alpine.data('staffAvatarCropper', () => {
        let root = null;
        let cropper = null;
        let minZoom = null;

        const ref = (name) => root?.querySelector(`[x-ref="${name}"]`);

        return {
            imageSrc: null,
            preview: null,
            currentAvatar: null,
            error: null,
            loading: false,

            init() {
                root = this.$el;
                this.currentAvatar = root.dataset.currentAvatar || null;
            },

            chooseFile(event) {
                const file = event.target.files?.[0];

                this.error = null;

                if (!file) {
                    return;
                }

                if (!ALLOWED_TYPES.includes(file.type)) {
                    this.error = 'Please choose a JPEG, PNG or WebP image.';
                    event.target.value = '';

                    return;
                }

                if (file.size > MAX_FILE_SIZE) {
                    this.error = 'The image must not be larger than 1 MB.';
                    event.target.value = '';

                    return;
                }

                this.destroyCropper();
                this.imageSrc = URL.createObjectURL(file);
                event.target.value = '';

                // Wait for the crop panel to be visible before measuring its size.
                this.$nextTick(() => requestAnimationFrame(() => this.initCropper()));
            },

            initCropper() {
                const image = ref('cropImage');

                if (!image) {
                    return;
                }

                cropper = new Cropper(image, {
                    aspectRatio: 1,
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 1,
                    movable: true,
                    zoomable: true,
                    rotatable: false,
                    scalable: false,
                    zoomOnWheel: true,
                    guides: false,
                    highlight: false,
                    center: false,
                    background: false,
                    cropBoxMovable: true,
                    cropBoxResizable: false,
                    toggleDragModeOnDblclick: false,
                    ready: () => {
                        const { width, height } = cropper.getContainerData();

                        minZoom = Math.max(width / image.naturalWidth, height / image.naturalHeight);
                        cropper.zoomTo(minZoom);
                        cropper.setCropBoxData({ left: 0, top: 0, width, height });

                        const range = ref('zoomRange');
                        if (range) {
                            range.value = 0;
                        }
                    },
                    zoom: (event) => {
                        const range = ref('zoomRange');

                        if (!minZoom || !range) {
                            return;
                        }

                        const percent = ((event.detail.ratio / minZoom) - 1) / 3 * 100;
                        range.value = Math.max(0, Math.min(100, percent));
                    },
                });
            },

            zoomByPercent(value) {
                if (!cropper || !minZoom) {
                    return;
                }

                cropper.zoomTo(minZoom * (1 + (parseFloat(value) / 100) * 3));
            },

            apply() {
                if (!cropper) {
                    return;
                }

                const cropped = cropper.getCroppedCanvas({
                    width: OUTPUT_SIZE,
                    height: OUTPUT_SIZE,
                    imageSmoothingQuality: 'high',
                });

                // Draw the square crop through a circular clip so the corners are transparent.
                const circle = document.createElement('canvas');
                circle.width = OUTPUT_SIZE;
                circle.height = OUTPUT_SIZE;

                const context = circle.getContext('2d');
                context.beginPath();
                context.arc(OUTPUT_SIZE / 2, OUTPUT_SIZE / 2, OUTPUT_SIZE / 2, 0, Math.PI * 2);
                context.closePath();
                context.clip();
                context.drawImage(cropped, 0, 0);

                circle.toBlob((blob) => {
                    if (blob) {
                        this.upload(blob);
                    }
                }, 'image/png');
            },

            upload(blob) {
                if (blob.size > MAX_FILE_SIZE) {
                    this.error = 'The cropped image must not be larger than 1 MB.';

                    return;
                }

                const previewUrl = URL.createObjectURL(blob);

                this.error = null;
                this.loading = true;

                this.$wire.upload(
                    'staffProfilePic',
                    blob,
                    () => {
                        this.loading = false;
                        this.setPreview(previewUrl);
                        this.destroyCropper();
                    },
                    () => {
                        URL.revokeObjectURL(previewUrl);
                        this.loading = false;
                        this.error = 'The profile picture could not be uploaded.';
                    },
                );
            },

            cancel() {
                this.error = null;
                this.destroyCropper();
            },

            reset() {
                this.error = null;
                this.loading = false;
                this.currentAvatar = root?.dataset.currentAvatar || null;
                this.setPreview(null);
                this.destroyCropper();

                const input = ref('fileInput');
                if (input) {
                    input.value = '';
                }
            },

            destroyCropper() {
                cropper?.destroy();
                cropper = null;
                minZoom = null;

                if (this.imageSrc) {
                    URL.revokeObjectURL(this.imageSrc);
                    this.imageSrc = null;
                }
            },

            setPreview(url) {
                if (this.preview) {
                    URL.revokeObjectURL(this.preview);
                }

                this.preview = url;
            },
        };
    });
});
