@extends('layout.master')

@section('content')
<style>
  /* منوی اصلی */
  .menu-container {
    margin-top: 30px;
    width: 160px;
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

  .menu-items button:hover {
    background: #f1f1f1;
  }
  .slider{
    display: inline-block !important;
    margin: 0;
  }
</style>


<div class="menu-container text-center">
  <div class="menu-header">
    <div>کاپیتان</div>
    <span>➜</span>
  </div>
  <div class="menu-items">
    @foreach($cats as $cat)
    <a href="/cat_project/{{ $cat->id }}">{{ $cat->name }}</a>
    @endforeach
  </div>
</div>

@endsection