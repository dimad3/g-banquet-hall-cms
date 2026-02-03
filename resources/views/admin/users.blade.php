@extends('layouts.admin')
@section('title')
    Admin
@endsection
@section('content')
    <div class="container-fluid" style="padding-left: 0; padding-right: 0;">
        <div class="container" style="margin-top: 10px;">
            <form method="GET">
                @include('partials._total_and_search', [
                    ($items = $users),
                    ($itemsCount = $usersCount),
                    ($route = route('admin.users.index')),
                ])
                {{-- Users listing --}}
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>
                                <label for="id" class="col-form-label">ID</label>
                                <input id="id" class="form-control" name="id"
                                    value="{{ old('id', request('id')) }}" autocomplete="off">
                            </th>
                            <th>
                                <label for="name" class="col-form-label">Name</label>
                                <input id="name" class="form-control" name="name"
                                    value="{{ old('name', request('name')) }}" autocomplete="off">
                            </th>
                            {{-- <th>
                                <label for="last_name" class="col-form-label">Last name</label>
                                <input id="last_name" class="form-control" name="last_name"
                                    value="{{ old('last_name', request('last_name')) }}" autocomplete="off">
                            </th> --}}
                            <th>
                                <label for="email" class="col-form-label">Email</label>
                                <input id="email" class="form-control" name="email"
                                    value="{{ old('email', request('email')) }}" autocomplete="off">
                            </th>
                            {{-- <th>
                                <label for="status" class="col-form-label">Status</label>
                                <select id="status" class="form-control" name="status">
                                    <option value=""></option>
                                    @foreach ($statuses as $value => $label)
                                        <option value="{{ $value }}" @selected(old('status', request('status')) == $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach;
                                </select>
                            </th>
                            <th>
                                <label for="role" class="col-form-label">Role</label>
                                <select id="role" class="form-control" name="role">
                                    <option value=""></option>
                                    @foreach ($roles as $value => $label)
                                        <option value="{{ $value }}" @selected(old('role', request('role')) == $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach;
                                </select>
                            </th> --}}
                            <th>
                                <label for="email_verified_at" class="col-form-label">Email verified at</label>
                                <input id="email_verified_at" class="form-control" name="email_verified_at"
                                    value="{{ old('email_verified_at', request('email_verified_at')) }}" autocomplete="off"
                                    disabled>
                            </th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                {{-- <td>{{ $user->last_name }}</td> --}}
                                <td>{{ $user->email }}</td>
                                {{-- <td>
                                @if ($user->isWaiting())
                                    <span class="badge badge-secondary">Waiting</span>
                                @endif
                                @if ($user->isActive())
                                    <span class="badge badge-primary">Active</span>
                                @endif
                            </td>
                            <td>
                                @if ($user->isAdmin())
                                    <span class="badge badge-danger">Admin</span>
                                @elseif ($user->isModerator())
                                    <span class="badge badge-warning">Moderator</span>
                                @else
                                    <span class="badge badge-secondary">User</span>
                                @endif
                            </td> --}}
                                <td>{{ $user->email_verified_at }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </form>

            {{ $users->links('vendor.pagination.default') }}
        </div>
    </div>
@endsection
