@extends('layouts.adminmain')

@section('content')
{{-- 1. LOAD FONTS --}}
<link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

{{-- 2. CSS CUSTOM USER PAGE --}}
<style>
    :root {
        --primary-neon: #8b5cf6;
        --secondary-neon: #d946ef;
        --info-neon: #38bdf8;
        --dark-bg: #0f172a;
        --table-border: rgba(139, 92, 246, 0.2);
    }

    /* Content Wrapper */
    .content-wrapper {
        background: var(--dark-bg) !important;
        color: #f3f4f6;
        font-family: 'Poppins', sans-serif;
    }

    h1.page-title {
        font-family: 'Chakra Petch', sans-serif;
        font-weight: 700; text-transform: uppercase; margin-bottom: 30px;
        color: #fff; text-shadow: 0 0 10px rgba(139, 92, 246, 0.5);
        /* Hapus text-align center dari sini jika ada, defaultnya sudah kiri */
        text-align: left; 
    }

    /* --- TABLE STYLE --- */
    .table-container {
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(10px);
        border-radius: 12px; overflow: hidden;
        border: 1px solid var(--table-border);
        box-shadow: 0 0 20px rgba(0,0,0,0.2);
    }
    .table-cyber { width: 100%; margin-bottom: 0; color: #e2e8f0; }
    .table-cyber thead th {
        background: rgba(139, 92, 246, 0.1);
        border-bottom: 2px solid var(--primary-neon);
        color: var(--primary-neon);
        font-family: 'Chakra Petch'; text-transform: uppercase; letter-spacing: 1px;
        padding: 15px; border-top: none;
    }
    .table-cyber tbody td {
        border-bottom: 1px solid rgba(255,255,255,0.05);
        padding: 15px; vertical-align: middle; transition: 0.3s;
    }
    
    /* Hover Effect */
    .table-hover tbody tr:hover {
        background-color: rgba(139, 92, 246, 0.15) !important;
        color: #ffffff !important;
    }
    .table-hover tbody tr:hover td {
        background-color: rgba(139, 92, 246, 0.15) !important;
        color: #ffffff !important;
    }

    /* --- BADGES & AVATAR --- */
    .user-avatar {
        width: 40px; height: 40px; border-radius: 50%;
        border: 2px solid var(--secondary-neon);
        object-fit: cover;
    }
    
    /* Role Badges */
    .role-badge {
        padding: 5px 12px; border-radius: 6px; font-size: 0.75rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: 1px; display: inline-block;
    }
    .role-admin {
        background: linear-gradient(90deg, var(--primary-neon), var(--secondary-neon));
        color: #fff; box-shadow: 0 0 10px rgba(139, 92, 246, 0.4);
    }
    .role-user {
        background: rgba(56, 189, 248, 0.15);
        color: var(--info-neon); border: 1px solid var(--info-neon);
    }

    /* Password Hash Style */
    .hash-code {
        font-family: 'Courier New', monospace;
        color: #64748b; font-size: 0.85rem;
        background: rgba(0,0,0,0.3); padding: 4px 8px; border-radius: 4px;
        max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: inline-block;
    }
</style>

{{-- Hapus .content-wrapper disini --}}
<div class="container-fluid pt-4 pb-5">
    
    {{-- PERUBAHAN: Hapus class 'text-center' agar judul ada di kiri --}}
    <h1 class="page-title text-start"><i class="fas fa-users me-2"></i> {{ $title }}</h1>

    <div class="table-container">
        <table class="table table-cyber table-hover">
            <thead>
                <tr>
                    <th scope="col" width="5%">#</th>
                    <th scope="col" width="5%">Avatar</th>
                    <th scope="col">Username</th>
                    <th scope="col">Email</th>
                    <th scope="col">Password (Hash)</th>
                    <th scope="col">Address</th>
                    <th scope="col" class="text-center">Role</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $no => $dt)
                <tr>
                    <td>{{ $no + $data->firstItem() }}</td>
                    <td>
                        {{-- Generate Avatar dari Inisial Nama --}}
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($dt->name) }}&background=random&color=fff&size=128" alt="Avatar" class="user-avatar">
                    </td>
                    <td class="fw-bold">{{ $dt->name }}</td>
                    <td>{{ $dt->email }}</td>
                    <td>
                        <span class="hash-code" title="{{ $dt->password }}">{{ $dt->password }}</span>
                    </td>
                    <td class="text-muted small">
                        {{ $dt->address ? Str::limit($dt->address, 30) : '-' }}
                    </td>
                    <td class="text-center">
                        @if($dt->is_admin == 1)
                            <span class="role-badge role-admin"><i class="fas fa-shield-alt me-1"></i> Admin</span>
                        @else
                            <span class="role-badge role-user"><i class="fas fa-user me-1"></i> User</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if(method_exists($data, 'links'))
        <div class="mt-4 d-flex justify-content-end">
            {{ $data->links() }}
        </div>
    @endif

</div>
@endsection