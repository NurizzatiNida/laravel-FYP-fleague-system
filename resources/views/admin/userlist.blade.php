@extends('layouts.master')

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="toolbar" id="kt_toolbar">
        <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
            <div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">User
                    <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                    <small class="text-muted fs-7 fw-bold my-1 ms-1">User List</small>
                    <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                    <small class="text-muted fs-7 fw-bold my-1 ms-1">All Users</small>
                </h1>
            </div>
        </div>
    </div>
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card card-xl-stretch mb-5 mb-xl-8">
                <div class="card-header border-0 pt-5 d-flex justify-content-between align-items-center">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bolder fs-3 mb-1">All Users</span>
                    </h3>
                    <!-- Debugging output 
                    <div class="d-flex">
                    <select id="roleFilter" class="form-select form-select-sm">
                            <option value="">All Roles</option>
                            @foreach($roles as $key => $role)
                                <option value="{{ $key }}">{{ $role }}</option>
                            @endforeach
                        </select>
                    </div>-->

                </div>
                <div class="card-body py-3">
                    <div class="table-responsive">
                        <table class="table table-striped table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                            <thead>
                                <tr class="fw-bolder text-muted">
                                    <th class="text-center">No</th>
                                    <th class="text-left">Name</th>
                                    <th class="text-left">Email</th>
                                    <th class="text-left">Role</th>
                                    <th class="text-left">Created At</th>
                                </tr> 
                            </thead>
                            <tbody id="schedule_table">
                                @forelse ($users as $index => $user)
                                    <tr>
                                        <td class="text-center">{{ ($users->currentPage() - 1) * $users->perPage() + $index + 1 }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                                {{ $user->role }} <!-- Debugging output -->
                                                @if ($user->role == 0)
                                                    User
                                                @elseif ($user->role == 1)
                                                    Player
                                                @elseif ($user->role == 2)
                                                    Admin
                                                @else
                                                   
                                                @endif
                                            </td>
                                        <td>{{ \Carbon\Carbon::parse($user->created_at)->format('d-m-Y H:i:s') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No users found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end mt-3" id="pagination">
                        {{ $users->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('filterButton').addEventListener('click', function () {
        const role = document.getElementById('roleFilter').value;
        const query = document.getElementById('search').value;
        fetchUsers(query, role);
    });

    function fetchUsers(query = '', role = '') {
        $.ajax({
            url: "{{ route('userlist.search') }}",
            method: 'GET',
            data: { query: query, role: role },
            success: function (data) {
                $('#schedule_table').html(data.table_data);
                $('#pagination').html(data.pagination);
            }
        });
    }
</script>

@endsection
