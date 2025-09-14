 // Toggle sidebar on mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
        });

        document.getElementById('sidebarClose')?.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.remove('active');
        });

        // Toggle functionality for status switches
        document.querySelectorAll('.toggle-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const statusText = this.nextElementSibling.nextElementSibling;
                if (this.checked) {
                    statusText.textContent = 'Active';
                    statusText.classList.remove('text-red-600');
                    statusText.classList.add('text-green-600');
                } else {
                    statusText.textContent = 'Inactive';
                    statusText.classList.remove('text-green-600');
                    statusText.classList.add('text-red-600');
                }
            });
        });


    // Section navigation
    document.querySelectorAll('.section-btn').forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            document.querySelectorAll('.section-btn').forEach(btn => {
                btn.classList.remove('active', 'bg-tl', 'text-white');
                btn.classList.add('bg-gray-300');
            });

            // Add active class to clicked button
            this.classList.add('active', 'bg-tl', 'text-white');
            this.classList.remove('bg-gray-300');

            // Hide all sections
            document.querySelectorAll('.section-content').forEach(section => {
                section.classList.add('hidden');
            });

            // Show the selected section
            const sectionId = this.getAttribute('data-section') + '-section';
            document.getElementById(sectionId).classList.remove('hidden');
        });
    });

    // Initialize gliders for carousels
    window.addEventListener('load', function() {
        // Moment of Care carousel
        if (document.querySelector('#moment-care-section .glider')) {
            new Glider(document.querySelector('#moment-care-section .glider'), {
                slidesToShow: 1,
                slidesToScroll: 1,
                draggable: true,
                dots: '#moment-care-section .dots',
                arrows: {
                    prev: '#moment-care-section .glider-prev',
                    next: '#moment-care-section .glider-next'
                },
                responsive: [{
                        breakpoint: 640,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 2
                        }
                    },
                    {
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 3
                        }
                    }
                ]
            });
        }

        // Testimonials carousel
        if (document.querySelector('#testimonials-section .glider')) {
            new Glider(document.querySelector('#testimonials-section .glider'), {
                slidesToShow: 1,
                slidesToScroll: 1,
                draggable: true,
                dots: '#testimonials-section .dots',
                arrows: {
                    prev: '#testimonials-section .glider-prev',
                    next: '#testimonials-section .glider-next'
                },
                responsive: [{
                        breakpoint: 640,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 2
                        }
                    },
                    {
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 2
                        }
                    }
                ]
            });
        }
    });

    // Toggle functionality for status switches
    document.querySelectorAll('.toggle-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const statusText = this.nextElementSibling.nextElementSibling;
            if (statusText && statusText.tagName === 'SPAN') {
                if (this.checked) {
                    statusText.textContent = 'Active';
                    statusText.classList.remove('text-red-600');
                    statusText.classList.add('text-green-600');
                } else {
                    statusText.textContent = 'Inactive';
                    statusText.classList.remove('text-green-600');
                    statusText.classList.add('text-red-600');
                }
            }
        });
    });


        // DOM Elements
        const addBannerBtn = document.getElementById('addBannerBtn');
        const modal = document.getElementById('addBannerModal');
        const modalClose = document.getElementById('modalClose');
        const cancelBtn = document.getElementById('cancelBtn');
        const saveBannerBtn = document.getElementById('saveBannerBtn');
        const bannerForm = document.getElementById('bannerForm');
        const bannerImage = document.getElementById('bannerImage');
        const uploadImageBtn = document.getElementById('uploadImageBtn');
        const imagePreview = document.getElementById('imagePreview');
        const bannersTableBody = document.getElementById('bannersTableBody');

        // Open modal
        addBannerBtn.addEventListener('click', () => {
            modal.classList.remove('opacity-0', 'pointer-events-none');
            document.body.classList.add('modal-active');
            setTimeout(() => {
                modal.querySelector('.modal-container').classList.remove('scale-95');
                modal.querySelector('.modal-container').classList.add('scale-100');
            }, 10);
        });

        // Close modal
        const closeModal = () => {
            modal.querySelector('.modal-container').classList.remove('scale-100');
            modal.querySelector('.modal-container').classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('opacity-0', 'pointer-events-none');
                document.body.classList.remove('modal-active');
                bannerForm.reset();
                imagePreview.innerHTML = '<i class="fas fa-cloud-upload-alt text-gray-400 text-4xl"></i>';
            }, 150);
        };

        modalClose.addEventListener('click', closeModal);
        cancelBtn.addEventListener('click', closeModal);

        // Upload image button
        uploadImageBtn.addEventListener('click', () => {
            bannerImage.click();
        });

        // Preview image when selected
        bannerImage.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.innerHTML = `<img src="${e.target.result}" alt="Preview" class="h-full w-full object-cover">`;
                };
                reader.readAsDataURL(file);
            }
        });

        // Save banner
        saveBannerBtn.addEventListener('click', () => {
            const heading = document.getElementById('bannerHeading').value;
            const subHeading = document.getElementById('bannerSubHeading').value;
            const status = document.getElementById('bannerStatus').checked;
            
            if (!heading || !subHeading) {
                alert('Please fill in all required fields');
                return;
            }

            // Create a new banner row
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="h-12 w-20 bg-gray-200 rounded flex items-center justify-center">
                        ${bannerImage.files[0] ? 
                            `<img src="${URL.createObjectURL(bannerImage.files[0])}" alt="Banner" class="h-full w-full object-cover rounded">` : 
                            `<i class="fas fa-image text-gray-400"></i>`
                        }
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">${heading}</td>
                <td class="px-6 py-4 whitespace-nowrap">${subHeading}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="relative inline-block w-10 mr-2 align-middle select-none">
                        <input type="checkbox" name="toggle" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer" ${status ? 'checked' : ''}/>
                        <label class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                    </div>
                    <span class="${status ? 'text-green-600' : 'text-red-600'}">${status ? 'Active' : 'Inactive'}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <button class="text-blue-500 hover:text-blue-700 mr-3">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="text-red-500 hover:text-red-700">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;

            // Add the new row to the table
            bannersTableBody.appendChild(newRow);
            
            // Add event listener to the new toggle
            const newToggle = newRow.querySelector('.toggle-checkbox');
            const newStatusText = newRow.querySelector('span');
            newToggle.addEventListener('change', function() {
                if (this.checked) {
                    newStatusText.textContent = 'Active';
                    newStatusText.classList.remove('text-red-600');
                    newStatusText.classList.add('text-green-600');
                } else {
                    newStatusText.textContent = 'Inactive';
                    newStatusText.classList.remove('text-green-600');
                    newStatusText.classList.add('text-red-600');
                }
            });

            // Add event listener to the delete button
            const deleteBtn = newRow.querySelector('.text-red-500');
            deleteBtn.addEventListener('click', function() {
                bannersTableBody.removeChild(newRow);
            });

            // Close the modal and reset the form
            closeModal();
            
            // Show success message
            alert('Banner added successfully!');
        });

        // Initialize toggle functionality for existing banners
        document.querySelectorAll('.toggle-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const statusText = this.nextElementSibling.nextElementSibling;
                if (statusText && statusText.tagName === 'SPAN') {
                    if (this.checked) {
                        statusText.textContent = 'Active';
                        statusText.classList.remove('text-red-600');
                        statusText.classList.add('text-green-600');
                    } else {
                        statusText.textContent = 'Inactive';
                        statusText.classList.remove('text-green-600');
                        statusText.classList.add('text-red-600');
                    }
                }
            });
        });

        // Initialize delete functionality for existing banners
        document.querySelectorAll('.text-red-500').forEach(button => {
            button.addEventListener('click', function() {
                const row = this.closest('tr');
                row.parentNode.removeChild(row);
            });
        });

