@extends('layouts.admin')

@section('title','Edit User')

@section('content')

<div class="container-fluid">

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white">

            <h4 class="fw-bold mb-0">

                Edit User

            </h4>

        </div>

        <div class="card-body">

            <form
                action="{{ route('user.update',$user->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label">

                        Nama

                    </label>

                    <input
                        type="text"
                        name="nama"
                        value="{{ $user->nama }}"
                        class="form-control">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Email

                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ $user->email }}"
                        class="form-control">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Role

                    </label>

                    <select
                        name="role"
                        class="form-select">

                        <option
                            value="pelanggan"
                            {{ $user->role == 'pelanggan' ? 'selected' : '' }}>

                            Pelanggan

                        </option>

                        <option
                            value="admin"
                            {{ $user->role == 'admin' ? 'selected' : '' }}>

                            Admin

                        </option>

                    </select>

                </div>

                <a
                    href="{{ route('user.index') }}"
                    class="btn btn-secondary">

                    Kembali

                </a>

                <button
                    type="submit"
                    class="btn btn-success">

                    Update

                </button>

            </form>

        </div>

    </div>

</div>

@endsection