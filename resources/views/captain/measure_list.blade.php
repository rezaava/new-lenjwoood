@extends('layout.master')

@section('content')
<style>
  .bt {
    padding: 6px 10px;
    border: none;
    border-radius: 6px;
    background-color: white;
    color: black;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s;
    text-align: center;
    height: 100px;
  }

  .menu-list button {
    width: 100%;
    padding: 6px 10px;
    border: none;
    border-radius: 6px;
    background-color: white;
    color: black;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s;
    text-align: center;
  }

  .menu-list button:hover {
    background-color: #c1d1ff;
  }

  .card {
    width: 30%;
    height: 10rem;
    border: none;
    float: right;
    margin: 10px;
    margin-top: 3rem;
    margin-right: 2rem;
  }

  p {
    text-align: right;
    color: blue;
  }

  .btn {
    height: 50px;
    width: 100%;
    background-color: #3f4cc8;
    color: #fff;
  }

  .col-2 {
    float: right;
  }

  .status-table {
    border: 1px solid #ddd;
    border-radius: 8px;
    width: 100%;
    float: right;
  }

  .status-row {
    border-radius: 10px;
    padding: 8px;
    border-bottom: 1px solid #eee;
    font-size: 14px;
  }

  .status-row:last-child {
    border-bottom: none;
  }

  .status-label {

    padding: 4px 10px;
    border-radius: 6px;
    font-size: 12px;
    color: #fff;
    font-weight: bold;
    margin-left: 10px;
  }

  .status-blue {
    background: #3f4cc8;
    float: left;
  }

  .status-yellow {
    background: #ffae00;
    float: left;
  }

  .status-red {
    float: left;
    background: #d9534f;
  }
</style>


<div class="container-fluid">
  <div class="row mt-4">
    <p class="mb-3 text-primary">اندازه گیری</p>
    
    <div class="status-table bg-white p-3 shadow">
      
    @foreach ($measurements as $measurement)
    
    <div class="status-row text-center">
      <span class="status-label status-blue"><a href="/form_measure/{{ $measurement->id }}">مشاهده</a></span>
      <span style="float: right;">
        {{ $measurement->desc }}
      </span>
      <span class=" ">تاریخ: {{ $measurement->created_at }}</span>
    </div>
    
    @endforeach
    </div>

  </div>

</div>


@endsection