@extends('layouts.mainlayout')

@section('title','HOME')
@section('content')
<div class="container">
    <p>ini adalah halaman HOME</p>
    <h2>Selamat Datang, {{$name}} anda adalah {{$role}}</h2>

    <!--   @if($role == 'admin')
        <a href="">Ke Halaman Admin</a>
        @elseif($role=='staff')
        <a href="">Ke Halaman staff</a>
        @else
        <a href="">Ke Halaman Lain</a>
        @endif-->

    @switch($role)
    @case($role=='admin')
    <a href="">Ke Halamam Admin</a>
    @break
    @case($role=='staff')
    <a href="">Ke Halamam Gudang</a>
    @break

    @default
    <a href="">Tidak ada halaman</a>
    @endswitch

    <br>
    @for($i=0;$i<=10;$i++)
        Nilai Perulangan {{$i}}<br>
        @endfor
</div>


<table class="container">
    <tr>
        <th>No.</th>
        <th>Nama </th>
    </tr>
    @foreach($buah as $data)
    <tr>
        <td>{{$loop->iteration}}</td>
        <td>{{$data}}</td>
    </tr>
    @endforeach
</table>
@endsection