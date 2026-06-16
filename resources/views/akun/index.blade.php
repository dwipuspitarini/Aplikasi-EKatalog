@extends('layouts.admin')

@section('title', 'Akun')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body text-center">

                <h4 class="mb-3">Informasi Akun</h4>

                <p>
                    <strong>Nama Admin:</strong><br>
                    {{ Auth::user()->username }}
                </p>

                <a href="{{ route('register') }}" class="btn btn-success mb-3">
                    Tambah User Baru
                </a>


                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-danger">
                        Logout
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
