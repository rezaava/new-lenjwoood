@extends('layout.master')

@section('content')
<style>
  .menu-container {
    width: 100%;
    border-radius: 8px;
    background: #3c4bc9;
    color: #fff;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    overflow: hidden;
  }

  .menu-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #f6f7fb;
    color: #283593;
    font-weight: 700;
    font-size: 16px;
    padding: 10px 12px;
    border-bottom: 2px solid #2e38a0;
  }

  .menu-header span {
    transform: rotate(180deg);
    display: inline-block;
    color: #283593;
    font-size: 14px;
  }

  .menu-items {
    background: #3c4bc9;
    padding: 12px 10px;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .menu-items a {
    background: #fff;
    color: #000;
    border: none;
    border-radius: 6px;
    padding: 6px 0;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s ease;
  }

  .btn {
    background-color: #fff;
  }

  .project-image {
    opacity: 0.4;
    pointer-events: none;
    transition: opacity 0.3s ease;
  }

  .project-image.active {
    opacity: 1;
    pointer-events: auto;

  }

  .task-image {
    max-width: 100%;
    height: auto;
    opacity: 0.4;
    pointer-events: none;
    transition: 0.3s ease;
  }


  .task-image.active {
    opacity: 1;
    pointer-events: auto;
    cursor: pointer;
    transform: scale(1.05);
  }

  .task-image.active:hover {
    transform: scale(1.1);
  }
  .slider{
    display: inline-block !important;
    margin: 0;
  }

  @media(max-width: 768px) {
    .cm {
      margin-top: 50px;
    }
  }
</style>

<div class="container-fluid" style="margin-top: 20px;">
  <div class="row">

    <!-- منوی پروژه‌ها -->
    <div class="col-md-2">
      <div class="menu-container text-center">
        <div class="menu-header">
          <div style="margin-right: 40px;">{{ $cat->name }}</div>
          <span>➜</span>
        </div>
        <div class="menu-items">
          @foreach($projects as $project)
          <a href="#" class="project-link" data-id="{{ $project->id }}">{{ $project->name }}</a>
          @endforeach
          <button class="btn" id="addProjectBtn">افزودن پروژه</button>
        </div>
      </div>
    </div>

    <!-- بخش عکس‌ها -->
    <div class="col-md-10">
      <h4 style="text-align: right;">عمومی</h4>
     
        <div class="row text-center" id="taskArea">
          <div class="col-lg-3 col-md-4 col-sm-6 col-12 cm">
            <img src="{{ asset('Untitled-2.gif') }}"
              class="task-image"
              data-task="measure">
            <p>اندازه‌گیری</p>
          </div>

          <div class="col-lg-3 col-md-4 col-sm-6 col-12">
            <img src="{{ asset('Untitled-2.gif') }}"
              class="task-image"
              data-task="design">
            <p>طراحی</p>
          </div>

          <div class="col-lg-3 col-md-4 col-sm-6 col-12">
            <img src="{{ asset('Untitled-2.gif') }}"
              class="task-image"
              data-task="measure_list">
            <p>لیست اندازه‌گیری</p>
          </div>

          <div class="col-lg-3 col-md-4 col-sm-6 col-12">
            <img src="{{ asset('Untitled-2.gif') }}"
              class="task-image"
              data-task="design_list">
            <p>لیست طراحی</p>
          </div>

        </div>

        <h4 style="text-align: right;">مدیریت</h4>
        <div class="row text-center" id="taskArea">
          <div class="col-lg-3 col-md-4 col-sm-6 col-12 cm">
            <a href="/request_user/{{ Auth::user()->id }}"><img src="{{ asset('Untitled-2.gif') }}" style="width: 100%;"></a>
            <p>درخواست ها</p>
            </div>
      
         </div>

  </div>
</div>




<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let selectedProjectId = null;

// تابعی برای فعال‌کردن event روی لینک پروژه‌ها
function attachProjectClickHandlers() {
  document.querySelectorAll('.project-link').forEach(link => {
    link.addEventListener('click', (e) => {
      e.preventDefault();

      selectedProjectId = link.dataset.id;

      // استایل فعال روی پروژه انتخاب‌شده
      document.querySelectorAll('.project-link').forEach(a => a.classList.remove('active'));
      link.classList.add('active');

      // فعال کردن همه عکس‌ها
      document.querySelectorAll('.task-image').forEach(img => img.classList.add('active'));
    });
  });
}

// اولین بار: اجرای تابع برای لینک‌های اولیه
attachProjectClickHandlers();

// افزودن پروژه جدید
document.getElementById('addProjectBtn').addEventListener('click', () => {
  Swal.fire({
    title: 'نام پروژه را وارد کنید',
    input: 'text',
    inputPlaceholder: 'نام پروژه',
    showCancelButton: true,
    confirmButtonText: 'ثبت',
    cancelButtonText: 'لغو',
    inputValidator: (value) => {
      if (!value) {
        return 'لطفا نام پروژه را وارد کنید!';
      }
    }
  }).then((result) => {
    if (result.isConfirmed) {
      const projectName = result.value;

      fetch("{{ route('project.store') }}", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
          name: projectName,
          cat_project_id: {{ $cat->id }}
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          Swal.fire({
            icon: 'success',
            title: 'موفق!',
            text: data.message,
            timer: 1500,
            showConfirmButton: false
          });

          // افزودن لینک جدید بدون رفرش
          const menu = document.querySelector('.menu-items');
          const newLink = document.createElement('a');
          newLink.href = '#';
          newLink.textContent = data.project.name;
          newLink.classList.add('project-link');
          newLink.dataset.id = data.project.id;

          // اضافه کردن قبل از دکمه افزودن پروژه
          menu.insertBefore(newLink, document.getElementById('addProjectBtn'));

          // مجدد eventListener رو به لینک جدید وصل می‌کنیم
          attachProjectClickHandlers();
        } else {
          Swal.fire('خطا', 'مشکلی پیش آمد!', 'error');
        }
      })
      .catch(() => {
        Swal.fire('خطا', 'ارتباط با سرور برقرار نشد.', 'error');
      });
    }
  });
});

// کلیک روی عکس‌ها
document.querySelectorAll('.task-image').forEach(img => {
  img.addEventListener('click', () => {
    if (!selectedProjectId) {
      Swal.fire('توجه', 'لطفاً ابتدا یک پروژه را انتخاب کنید.', 'warning');
      return;
    }

    const task = img.dataset.task;
    window.location.href = `/project/${selectedProjectId}/${task}`;
  });
});
</script>



@endsection