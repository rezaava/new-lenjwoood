@extends('layout.master')

@section('li')



<li>
    <a href="/captain"> کاپیتان</a>
</li>


@endsection

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    .form-container {
        max-width: 800px;
        margin: 0 auto;
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        padding: 25px;
    }

    .form-title {
        color: #3f4cc8;
        text-align: center;
        margin-bottom: 25px;
        font-weight: bold;
    }

    .form-control {
        border-radius: 10px;
        padding: 10px;
        border: 1px solid #ddd;
    }

    .form-control:focus {
        border-color: #3f4cc8;
        box-shadow: 0 0 0 0.2rem rgba(63, 76, 200, 0.25);
    }

    .image-upload-container {
        margin: 15px 0;
    }

    .image-preview {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
    }

    .image-item {
        position: relative;
        width: 100px;
        height: 100px;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .image-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .remove-image {
        position: absolute;
        top: 5px;
        left: 5px;
        background: rgba(255, 0, 0, 0.7);
        color: white;
        border: none;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 12px;
    }

    .upload-btn {
        width: 100px;
        height: 100px;
        border: 2px dashed #3f4cc8;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #3f4cc8;
        cursor: pointer;
        transition: all 0.3s;
        background-color: #f8f9ff;
    }

    .upload-btn:hover {
        background-color: #e9ecff;
    }

    .map-container {
        height: 300px;
        border-radius: 10px;
        margin: 15px 0;
        overflow: hidden;
    }

    .coordinates-info {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .specialist-item {
        transition: all 0.3s;
        cursor: pointer;
    }

    .specialist-item:hover {
        background-color: #f0f2ff;
    }

    .selected-specialist {
        background-color: #e9ecff;
        border-color: #3f4cc8 !important;
    }

    .btn-primary {
        background-color: #3f4cc8;
        border-color: #3f4cc8;
    }

    .btn-primary:hover {
        background-color: #2f3aa8;
        border-color: #2f3aa8;
    }

    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
        padding: 12px;
        font-size: 18px;
        font-weight: bold;
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    .rating {
        color: #ffc107;
    }

    .loading {
        display: none;
        color: #3f4cc8;
        text-align: center;
        padding: 10px;
    }

    .text-start {
        text-align: right !important;
    }

    .rounded-3 {
        border-radius: 10px !important;
    }

    .gap-3 {
        gap: 10px !important;
    }
</style>



<div class="container-fluid">
    <div class="row">


        <div class="col-md-12">
            <div class="form-container text-start mt-4">
        <form action="/project/{{ $project->id }}/design" method="post" enctype="multipart/form-data">
                    @CSRF
                    <h2 class="form-title"> طراحی پروژه {{ $project->name }}</h2>

                  

                    <!-- فیلد شماره تماس -->
                    @isset($measurement)
                        
                    <div class="mb-3">
                        <label for="number" class="form-label">مشخصات</label>
                        <input type="text" id="number" name="specs" class="form-control" value="{{ $measurement->address }} {{ $measurement->mobile }}" placeholder="">
                    </div>

                    <div class="mb-3">
                        <label for="xx" class="form-label">پرونده اندازه گیری</label>
                        <a href="/form_measure/{{ $measurement->id }}">
                            <button type="button" class="btn btn-primary form-control">مشاهده پرونده</button></a>
                    </div>
                    @else
                    <div class="mb-3">
                        <label for="number" class="form-label">مشخصات</label>
                        <a href="/project/{{ $project->id }}/measure">
                            <button type="button" class="btn btn-primary form-control">اضافه</button></a>
                    </div>
                    <div class="mb-3">
                        <label for="xx" class="form-label">پرونده اندازه گیری</label>
                        <a href="/project/{{ $project->id }}/measure">
                            <button type="button" class="btn btn-primary form-control">ایجاد</button></a>
                    </div>
                    @endisset 
                    
                    

                    <!-- بخش آپلود تصاویر -->
                    <div class="mb-3">
                        <label class="form-label">تصاویر</label>
                        <div class="image-upload-container">
                            <div class="image-preview" id="imagePreview">
                                <!-- تصاویر آپلود شده در اینجا نمایش داده می‌شوند -->
                                <div class="upload-btn" id="uploadTrigger">
                                    <i class="fas fa-plus fa-2x"></i>
                                </div>
                            </div>
        <input type="file" id="imageUpload" name="files[]" multiple accept="image/*" style="display: none;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="cc" class="form-label">فرم طراحی</label>
                        <input type="text" id="cc" name="form" class="form-control" placeholder="">
                    </div>

                    <!-- فیلد توضیحات -->
                    <div class="mb-3">
                        <label for="text" class="form-label">توضیحات</label>
                        <textarea id="text" name="desc" class="form-control" placeholder="توضیحات خود را وارد کنید..."></textarea>
                    </div>

                    <!-- بخش نقشه -->
                 
                    <!-- <div class="mb-3">
                        <label for="location" class="form-label">آدرس</label>
                        <input type="text" id="location" name="address" class="form-control" placeholder="آدرس یا نام مکان">
                        <div class="loading" id="addressLoading">
                            <i class="fas fa-spinner fa-spin"></i> در حال دریافت آدرس...
                        </div>
                        <div class="map-container" id="map"> -->
                            <!-- نقشه در اینجا لود خواهد شد -->
                        <!-- </div> -->
                        <!-- اطلاعات مختصات -->
                        <!-- مقادیر واقعی برای ارسال به سرور -->
                        <!-- <input type="text" name="arz" hidden id="latitudeInput">
                        <input type="text" name="tul" hidden id="longitudeInput"> -->

                        <!-- مقادیر فقط برای نمایش روی صفحه -->
                        <!-- <div class="coordinates-info">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>عرض جغرافیایی:</strong>
                                    <span id="latitudeDisplay">31.897423</span>
                                </div>
                                <div class="col-md-6">
                                    <strong>طول جغرافیایی:</strong>
                                    <span id="longitudeDisplay">54.356857</span>
                                </div>
                            </div>
                        </div>

                    </div> -->

                    <!-- انتخاب متخصص -->
                    <div class="specialist-section mt-4">
                        <div class="row">
                            <!-- ستون پیشنهاد براساس منطقه -->
                            <div class="col-md-8">
                            <p class="fw-bold">انتخاب متخصص</p>
                                <ul class="list-unstyled" id="specialistList">
                                    <li class="specialist-item rounded-3 d-flex justify-content-between align-items-center mb-2 p-3 border" data-id="1">
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="fw-bold text-primary fs-5">کابینت ماهان</span>
                                            <span class="rating mb-0">★★★★★</span>
                                            <span class="text-muted">(5.0)</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <button class="btn btn-primary plus-btn px-3 py-2 fw-bold"
                                                type="button"
                                                data-id="1"
                                                data-name="کابینت ماهان"
                                                data-target="userInput1">
                                                <i class="fas fa-user-plus me-1"></i> انتخاب کاربر
                                            </button>
                                            <input type="hidden" name="selected_users[1]" id="userInput1">
                                        </div>
                                    </li>

                                    <li class="specialist-item rounded-3 d-flex justify-content-between align-items-center mb-2 p-3 border" data-id="2">
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="fw-bold text-primary fs-5">کابینت نیک‌تاک</span>
                                            <span class="rating mb-0">★★★★☆</span>
                                            <span class="text-muted">(4.5)</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <button class="btn btn-primary plus-btn px-3 py-2 fw-bold"
                                                type="button"
                                                data-id="2"
                                                data-name="کابینت نیک‌تاک"
                                                data-target="userInput2">
                                                <i class="fas fa-user-plus me-1"></i> انتخاب کاربر
                                            </button>
                                            <input type="hidden" name="selected_users[2]" id="userInput2">
                                        </div>
                                    </li>

                                    <li class="specialist-item rounded-3 d-flex justify-content-between align-items-center mb-2 p-3 border" data-id="3">
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="fw-bold text-primary fs-5">کابینت مدرن</span>
                                            <span class="rating mb-0">★★★☆☆</span>
                                            <span class="text-muted">(3.8)</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <button class="btn btn-primary plus-btn px-3 py-2 fw-bold"
                                                type="button"
                                                data-id="3"
                                                data-name="کابینت مدرن"
                                                data-target="userInput3">
                                                <i class="fas fa-user-plus me-1"></i> انتخاب کاربر
                                            </button>
                                            <input type="hidden" name="selected_users[3]" id="userInput3">
                                        </div>
                                    </li>
                                </ul>

                            </div>

                            <!-- ستون دکمه های + -->
                            <div class="col-md-4 text-end">
                                <!-- <p class="fw-bold">انتخاب متخصص</p> -->
                                <!-- <div class="d-flex flex-column gap-2" id="selectedSpecialists"> -->
                                    <!-- متخصصان انتخاب شده در اینجا نمایش داده می‌شوند -->
                                <!-- </div> -->
                            </div>
                        </div>
                    </div>
                    <!-- <input type="hidden" name="selected_users" id="selectedUsersInput"> -->

                    <!-- دکمه ثبت درخواست -->
                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-success w-100" style="border-radius: 10px;">
                            ثبت درخواست
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>





<!-- کتابخانه SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ------------------------------
        // 📸 مدیریت آپلود تصاویر
        // ------------------------------
        const uploadTrigger = document.getElementById('uploadTrigger');
        const imageUpload = document.getElementById('imageUpload');
        const imagePreview = document.getElementById('imagePreview');
        const form = document.querySelector('form');
        let allFiles = [];

        // کلیک روی دکمه +
        uploadTrigger.addEventListener('click', () => imageUpload.click());

        // انتخاب فایل‌ها
        imageUpload.addEventListener('change', function() {
            const files = Array.from(this.files);

            files.forEach(file => {
                if (!file.type.startsWith('image/')) return;
                allFiles.push(file);

                const reader = new FileReader();
                reader.onload = e => {
                    const imageItem = document.createElement('div');
                    imageItem.className = 'image-item';
                    imageItem.innerHTML = `
                    <img src="${e.target.result}" alt="">
                    <button class="remove-image">×</button>
                `;
                    imagePreview.insertBefore(imageItem, uploadTrigger);

                    imageItem.querySelector('.remove-image').addEventListener('click', () => {
                        allFiles = allFiles.filter(f => f !== file);
                        imageItem.remove();
                    });
                };
                reader.readAsDataURL(file);
            });

            this.value = ''; // ریست کردن input
        });

        // ------------------------------
        // 💾 ارسال فرم با SweetAlert
        // ------------------------------
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(form);
            allFiles.forEach(f => formData.append('files[]', f));

            // نمایش پیام در حال ارسال
            Swal.fire({
                title: 'در حال ذخیره...',
                text: 'لطفاً منتظر بمانید',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            fetch(form.action, {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    Swal.close();
                    if (response.ok) {
                        Swal.fire({
                            icon: 'success',
                            title: 'ذخیره شد ✅',
                            text: 'اطلاعات و تصاویر با موفقیت ثبت شدند.',
                            confirmButtonText: 'باشه',
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطا ❌',
                            text: 'مشکلی در ذخیره اطلاعات پیش آمد.',
                        });
                    }
                })
                .catch(err => {
                    Swal.close();
                    console.error(err);
                    Swal.fire({
                        icon: 'error',
                        title: 'خطا در ارتباط',
                        text: 'لطفاً دوباره تلاش کنید.',
                    });
                });
        });

        // ------------------------------
        // 🗺️ مدیریت نقشه
        // ------------------------------
        const addressLoading = document.getElementById('addressLoading');
        const defaultLat = 31.897423;
        const defaultLng = 54.356857;

        const map = L.map('map').setView([defaultLat, defaultLng], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        let marker = L.marker([defaultLat, defaultLng], {
            draggable: true
        }).addTo(map);

        function getAddressFromCoordinates(lat, lng) {
            addressLoading.style.display = 'block';
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&accept-language=fa&addressdetails=1`)
                .then(response => response.json())
                .then(data => {
                    addressLoading.style.display = 'none';
                    if (data && data.address) {
                        const parts = [];
                        if (data.address.state) parts.push(data.address.state);
                        if (data.address.county) parts.push(data.address.county);
                        if (data.address.city) parts.push(data.address.city);
                        if (data.address.suburb) parts.push(data.address.suburb);
                        if (data.address.neighbourhood) parts.push(data.address.neighbourhood);
                        if (data.address.road) parts.push(data.address.road);
                        document.getElementById('location').value = parts.join('، ');
                    } else {
                        document.getElementById('location').value = 'آدرس یافت نشد';
                    }
                })
                .catch(error => {
                    addressLoading.style.display = 'none';
                    console.error('خطا در دریافت آدرس:', error);
                    document.getElementById('location').value = 'خطا در دریافت آدرس';
                });
        }

        map.on('click', e => {
            marker.setLatLng(e.latlng);
            updateCoordinates(e.latlng.lat, e.latlng.lng);
            getAddressFromCoordinates(e.latlng.lat, e.latlng.lng);
        });

        marker.on('dragend', e => {
            const pos = marker.getLatLng();
            updateCoordinates(pos.lat, pos.lng);
            getAddressFromCoordinates(pos.lat, pos.lng);
        });

        function updateCoordinates(lat, lng) {
            document.getElementById('latitudeDisplay').textContent = lat.toFixed(6);
            document.getElementById('longitudeDisplay').textContent = lng.toFixed(6);
            document.getElementById('latitudeInput').value = lat.toFixed(6);
            document.getElementById('longitudeInput').value = lng.toFixed(6);
        }

        // ------------------------------
        // 👷 مدیریت انتخاب متخصصان
        // ------------------------------
        const specialistItems = document.querySelectorAll('.specialist-item');
        const selectedSpecialists = document.getElementById('selectedSpecialists');
        let selectedIds = [];

        specialistItems.forEach(item => {
            item.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.querySelector('.fw-bold').textContent;

                if (selectedIds.includes(id)) {
                    selectedIds = selectedIds.filter(x => x !== id);
                    this.classList.remove('selected-specialist');
                    const btn = document.querySelector(`.specialist-btn[data-id="${id}"]`);
                    if (btn) btn.remove();
                } else {
                    selectedIds.push(id);
                    this.classList.add('selected-specialist');

                    // const btn = document.createElement('button');
                    // btn.className = 'btn btn-primary mb-1 specialist-btn';
                    // btn.setAttribute('data-id', id);
                    // btn.textContent = name;

                    btn.addEventListener('click', function() {
                        const sid = this.getAttribute('data-id');
                        selectedIds = selectedIds.filter(x => x !== sid);
                        const item = document.querySelector(`.specialist-item[data-id="${sid}"]`);
                        if (item) item.classList.remove('selected-specialist');
                        this.remove();
                    });

                    selectedSpecialists.appendChild(btn);
                }
            });
        });
    });


   
    // ------------------------------
    // ✅ باز کردن مودال SweetAlert2 با لیست کاربران از دیتابیس
    // ------------------------------
    document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.plus-btn').forEach(btn => {
        btn.addEventListener('click', async function(e) {
            e.stopPropagation();

            const name = this.getAttribute('data-name');
            const targetInputId = this.getAttribute('data-target');

            try {
                const res = await fetch('/users/list2');
                if (!res.ok) throw new Error('خطا در دریافت داده از سرور');
                const users = await res.json();

                if (!Array.isArray(users) || users.length === 0) {
                    Swal.fire({
                        icon: 'info',
                        title: 'هیچ کاربری یافت نشد',
                        text: 'در حال حاضر کاربری برای نمایش وجود ندارد.',
                    });
                    return;
                }

                const userListHtml = users.map(u => `
                    <div class="form-check text-start mb-2">
                        <input class="form-check-input user-radio" 
                               type="radio" 
                               name="userChoice-${targetInputId}" 
                               id="user-${u.id}-${targetInputId}" 
                               value="${u.id}">
                        <label class="form-check-label" for="user-${u.id}-${targetInputId}">
                            ${u.full_name}
                        </label>
                    </div>
                `).join('');

                Swal.fire({
                    title: `انتخاب متخصص برای ${name}`,
                    html: `
                        <div class="text-start">
                            <p>یکی از کاربران زیر را انتخاب کنید:</p>
                            <div style="max-height:250px; overflow-y:auto;">${userListHtml}</div>
                        </div>
                    `,
                    confirmButtonText: 'تأیید',
                    showCancelButton: true,
                    cancelButtonText: 'انصراف',
                    preConfirm: () => {
                        const checked = document.querySelector(`input[name="userChoice-${targetInputId}"]:checked`);
                        if (!checked) {
                            Swal.showValidationMessage('لطفاً یک کاربر را انتخاب کنید');
                            return false;
                        }
                        return checked.value;
                    }
                }).then(result => {
                    if (result.isConfirmed) {
                        const selectedId = result.value;
                        const targetInput = document.getElementById(targetInputId);
                        targetInput.value = selectedId;

                        Swal.fire({
                            icon: 'success',
                            title: 'ثبت شد ✅',
                            text: `کاربر با موفقیت برای ${name} انتخاب شد.`,
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                });
            } catch (error) {
                console.error(error);
                Swal.fire({
                    icon: 'error',
                    title: 'خطا',
                    text: 'مشکلی در دریافت لیست کاربران پیش آمد.',
                });
            }
        });
    });
});
</script>

@endsection