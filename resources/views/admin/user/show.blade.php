@extends('layouts.admin')

@section('title','Detail User')

@section('content')

<div class="container-fluid">

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white">

            <h4 class="fw-bold mb-0">

                Detail User

            </h4>

        </div>

        <div class="card-body">

            <table class="table">

                <tr>

                    <th width="200">

                        Nama

                    </th>

                    <td>

                        {{ $user->nama }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Email

                    </th>

                    <td>

                        {{ $user->email }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Role

                    </th>

                    <td>

                        @if($user->role == 'admin')

                            <span class="badge bg-danger">

                                Admin

                            </span>

                        @else

                            <span class="badge bg-primary">

                                Pelanggan

                            </span>

                        @endif

                    </td>

                </tr>

                <tr>

                    <th>

                        Dibuat

                    </th>

                    <td>

                        {{ $user->created_at->format('d M Y H:i') }}

                    </td>

                </tr>

            </table>

            <a
                href="{{ route('user.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </div>

</div>

@endsection