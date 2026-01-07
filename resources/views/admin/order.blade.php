@extends('layouts.adminmain')

@section('content')
{{-- 1. LOAD FONTS --}}
<link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

{{-- 2. CSS CUSTOM ORDER PAGE --}}
<style>
    :root {
        --primary-neon: #8b5cf6;
        --secondary-neon: #d946ef;
        --success-neon: #34d399;
        --warning-neon: #facc15;
        --danger-neon: #ef4444;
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
        font-weight: 700; text-transform: uppercase; margin-bottom: 20px;
        color: #fff; text-shadow: 0 0 10px rgba(139, 92, 246, 0.5);
    }

    /* --- FILTER BAR --- */
    .filter-bar {
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(10px);
        padding: 20px; border-radius: 12px;
        border: 1px solid var(--table-border);
        margin-bottom: 20px;
    }

    .form-control-cyber, .custom-select-cyber {
        background: rgba(15, 23, 42, 0.8);
        border: 1px solid var(--table-border);
        color: #fff; border-radius: 6px; height: 45px;
    }
    .form-control-cyber:focus, .custom-select-cyber:focus {
        background: rgba(15, 23, 42, 1);
        border-color: var(--primary-neon);
        color: #fff; box-shadow: 0 0 5px rgba(139, 92, 246, 0.5);
    }
    
    label { font-size: 0.85rem; color: #94a3b8; margin-bottom: 5px; display: block; }

    .btn-filter {
        background: linear-gradient(90deg, var(--warning-neon), #eab308);
        border: none; color: #000; font-weight: 700;
        font-family: 'Chakra Petch'; text-transform: uppercase; letter-spacing: 1px;
        height: 45px; width: 100%; border-radius: 6px; transition: 0.3s;
        margin-top: 24px; /* Align with inputs */
    }
    .btn-filter:hover {
        box-shadow: 0 0 15px rgba(250, 204, 21, 0.6); transform: translateY(-2px); color: #000;
    }

    /* --- TABLE STYLE --- */
    .table-container {
        background: rgba(30, 41, 59, 0.5);
        border-radius: 12px; overflow: hidden;
        border: 1px solid var(--table-border);
    }
    .table-cyber {
        width: 100%; margin-bottom: 0; color: #e2e8f0;
    }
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

    /* Status Badges */
    .badge-status {
        padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;
        text-transform: uppercase; letter-spacing: 1px; display: inline-block; width: 100px; text-align: center;
    }
    .st-pending { background: rgba(250, 204, 21, 0.2); color: var(--warning-neon); border: 1px solid var(--warning-neon); }
    .st-success { background: rgba(52, 211, 153, 0.2); color: var(--success-neon); border: 1px solid var(--success-neon); }
    .st-cancel { background: rgba(239, 68, 68, 0.2); color: var(--danger-neon); border: 1px solid var(--danger-neon); }

    /* Action Button */
    .btn-status {
        background: transparent; border: 1px solid var(--secondary-neon); color: var(--secondary-neon);
        padding: 5px 15px; border-radius: 4px; font-size: 0.85rem; transition: 0.3s;
    }
    .btn-status:hover { background: var(--secondary-neon); color: #fff; box-shadow: 0 0 10px rgba(217, 70, 239, 0.5); }
    
    /* Modal Cyber Override */
    .modal-content-cyber {
        background: #1e293b; color: #fff; border: 1px solid var(--primary-neon);
        box-shadow: 0 0 30px rgba(0,0,0,0.5);
    }
</style>

{{-- Hapus .content-wrapper disini karena sudah ada di layout --}}
<div class="container-fluid pt-4 pb-5">
    
    <h1 class="page-title"><i class="fas fa-shopping-cart me-2"></i> Manage Orders</h1>

    {{-- FILTER PANEL --}}
    <div class="filter-bar">
        <form action="/filterorderdate" method="get" id="filterform">
            <div class="row g-3">
                
                {{-- Start Date --}}
                <div class="col-md-3">
                    <label>Start Date</label>
                    <input type="date" class="form-control form-control-cyber" name="startdate" value="{{ request('startdate') }}">
                </div>

                {{-- End Date --}}
                <div class="col-md-3">
                    <label>End Date</label>
                    <input type="date" class="form-control form-control-cyber" name="enddate" value="{{ request('enddate') }}">
                </div>

                {{-- Status --}}
                <div class="col-md-3">
                    <label>Delivery Status</label>
                    <select class="custom-select custom-select-cyber" name="status">
                        <option value="">All Status</option>
                        <option value="P" {{ request('status') == 'P' ? 'selected' : '' }}>Pending</option>
                        <option value="S" {{ request('status') == 'S' ? 'selected' : '' }}>Success</option>
                        <option value="C" {{ request('status') == 'C' ? 'selected' : '' }}>Canceled</option>
                    </select>
                </div>

                {{-- Show Entries --}}
                <div class="col-md-2">
                    <label>Limit</label>
                    <select class="custom-select custom-select-cyber" id="limitselect" name="limit" onchange="this.form.submit()">
                        <option value="5">5</option>
                        <option value="10" {{ request('limit') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('limit') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('limit') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('limit') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>

                {{-- Filter Button --}}
                <div class="col-md-1">
                    <button class="btn btn-filter" type="submit"><i class="fas fa-filter"></i></button>
                </div>

            </div>
        </form>
    </div>

    {{-- TABLE DATA --}}
    <div class="table-container">
        <table class="table table-cyber table-hover">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Customer</th>
                    <th scope="col">Product</th>
                    <th scope="col" class="text-center">Qty</th>
                    <th scope="col">Total Price</th>
                    <th scope="col">Order Date</th>
                    <th scope="col" class="text-center">Status</th>
                    <th scope="col" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @if(count($data) > 0)
                    @foreach ($data as $no => $or)
                    <tr>
                        <td>{{ $no + $data->firstItem() }}</td>
                        <td class="fw-bold text-white">{{ $or->users->name }}</td>
                        <td>{{ $or->products->name }}</td>
                        <td class="text-center">{{ $or->quantity }}</td>
                        <td style="font-family: 'Chakra Petch'; color: var(--success-neon); font-size: 1rem;">
                            {{ 'Rp '.number_format((float) preg_replace('/[^\d]/', '', $or->total_price), 0, ',', '.') }}
                        </td>
                        <td>
                            <i class="far fa-clock me-1 text-muted"></i> {{ $or->created_at->format('d M Y') }}
                        </td>
                        
                        {{-- Status Badge --}}
                        <td class="text-center">
                            @if($or->delivery_status == 'P')
                                <span class="badge-status st-pending">Pending</span>
                            @elseif($or->delivery_status == 'S')
                                <span class="badge-status st-success">Success</span>
                            @elseif($or->delivery_status == 'C')
                                <span class="badge-status st-cancel">Canceled</span>
                            @endif
                        </td>

                        {{-- Action Button --}}
                        <td class="text-center">
                            <a class="btn btn-status" data-toggle="modal" href="#edit{{ $or->id }}">
                                <i class="fas fa-cog me-1"></i> Update
                            </a>
                            {{-- Include Modal Status --}}
                            @include('admin.modal.modalorderstatus')
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No orders found matching your criteria.</p>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-4 d-flex justify-content-end">
        {{ $data->links() }}
    </div>

</div>

{{-- SCRIPTS --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/limit.js') }}"></script>

<script>
    @if(Session::has('updateorder'))
        toastr.success('{{ Session::get('updateorder') }}');
    @endif
</script>

@endsection