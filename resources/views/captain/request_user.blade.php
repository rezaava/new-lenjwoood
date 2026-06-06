@extends('layout.master')

@section('content')

<div class="container">
    <h3 class="mb-4 text-center">درخواست ها</h3>

    <!-- جدول ریسپانسیو -->
    <div class="table-responsive">
      <table class="table table-bordered table-striped table-hover">
        <thead class="thead-dark">
          <tr>
            
            <th>نام فرستنده</th>
            <th>نام پروژه</th>
            <th></th>
            <th></th>
          </tr>
        </thead>
        <tbody>
            @foreach ($measure_users as $measure_user)
                
            <tr>
                
                <td>
                    {{ $measure_user['sender']->name }}
                    {{  $measure_user['sender']->family }}
                </td>
                <td>
                    {{ $measure_user['project']->name }}
                </td>
                <td>
                    <button class="btn btn-success">تایید</button>
                </td>
                <td>
                    <button class="btn btn-danger">رد</button>
                </td>
            </tr>
            
            @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <!-- اسکریپت‌های بوت‌استرپ -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
    