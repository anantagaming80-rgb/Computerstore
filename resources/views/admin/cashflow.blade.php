@extends('layouts.adminmain')

@section('content')
{{-- 1. LOAD FONTS --}}
<link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

{{-- 2. CSS CUSTOM CASHFLOW PAGE --}}
<style>
    :root {
        --primary-neon: #8b5cf6;
        --secondary-neon: #d946ef;
        --success-neon: #34d399;
        --danger-neon: #ef4444;
        --info-neon: #38bdf8;
        --dark-bg: #0f172a;
        --card-bg: #1e293b;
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
    }

    /* --- INFO BOX (Financial Cards) --- */
    .finance-card {
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(10px);
        border-radius: 12px; padding: 20px;
        border: 1px solid rgba(255,255,255,0.1);
        display: flex; align-items: center; justify-content: space-between;
        transition: 0.3s; position: relative; overflow: hidden;
    }
    .finance-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.3); }
    
    .fc-content h6 { color: #94a3b8; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
    .fc-content h3 { font-family: 'Chakra Petch'; font-weight: 700; color: #fff; margin: 0; }
    
    .fc-icon {
        width: 50px; height: 50px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
    }

    /* Card Variants */
    .fc-balance { border-bottom: 2px solid var(--info-neon); }
    .fc-balance .fc-icon { background: rgba(56, 189, 248, 0.2); color: var(--info-neon); }
    
    .fc-in { border-bottom: 2px solid var(--success-neon); }
    .fc-in .fc-icon { background: rgba(52, 211, 153, 0.2); color: var(--success-neon); }
    
    .fc-out { border-bottom: 2px solid var(--danger-neon); }
    .fc-out .fc-icon { background: rgba(239, 68, 68, 0.2); color: var(--danger-neon); }

    /* --- FILTER BAR --- */
    .filter-bar {
        background: rgba(30, 41, 59, 0.7); border-radius: 12px; padding: 20px;
        border: 1px solid rgba(139, 92, 246, 0.2); margin-bottom: 20px;
    }
    .form-control-cyber {
        background: rgba(15, 23, 42, 0.8); border: 1px solid rgba(139, 92, 246, 0.3);
        color: #fff; border-radius: 6px;
    }
    .btn-neon-action {
        background: linear-gradient(90deg, var(--primary-neon), var(--secondary-neon));
        border: none; color: #fff; font-weight: 600; padding: 10px 20px;
        font-family: 'Chakra Petch'; text-transform: uppercase; letter-spacing: 1px;
        border-radius: 6px; transition: 0.3s;
    }
    .btn-neon-action:hover { box-shadow: 0 0 15px rgba(139, 92, 246, 0.6); color: #fff; transform: translateY(-2px); }

    /* --- TABLE STYLE --- */
    .table-container {
        background: rgba(30, 41, 59, 0.5); border-radius: 12px; overflow: hidden;
        border: 1px solid rgba(139, 92, 246, 0.2);
    }
    .table-cyber { width: 100%; margin-bottom: 0; color: #e2e8f0; }
    .table-cyber thead th {
        background: rgba(139, 92, 246, 0.1); border-bottom: 2px solid var(--primary-neon);
        color: var(--primary-neon); font-family: 'Chakra Petch'; padding: 15px;
    }
    .table-cyber tbody td { border-bottom: 1px solid rgba(255,255,255,0.05); padding: 15px; transition: 0.3s; }
    
    /* --- FIX HOVER TEXT COLOR (Solusi Masalah Anda) --- */
    .table-hover tbody tr:hover {
        background-color: rgba(139, 92, 246, 0.15) !important; /* Warna ungu transparan */
        color: #ffffff !important; /* Paksa teks jadi PUTIH */
    }
    
    /* Pastikan sel (td) juga mengikuti warna putih saat di hover */
    .table-hover tbody tr:hover td {
        color: #ffffff !important;
        background-color: rgba(139, 92, 246, 0.15) !important;
    }
    
    /* Type Badge */
    .badge-in { background: rgba(52, 211, 153, 0.15); color: var(--success-neon); border: 1px solid var(--success-neon); padding: 5px 10px; border-radius: 4px; font-weight: 600; font-size: 0.8rem; }
    .badge-out { background: rgba(239, 68, 68, 0.15); color: var(--danger-neon); border: 1px solid var(--danger-neon); padding: 5px 10px; border-radius: 4px; font-weight: 600; font-size: 0.8rem; }

    /* Modal */
    .modal-content-cyber { background: #1e293b; color: #fff; border: 1px solid var(--primary-neon); box-shadow: 0 0 30px rgba(0,0,0,0.5); }
    .input-group-text-dark { background: #0f172a; border-color: rgba(139, 92, 246, 0.3); color: #94a3b8; }
</style>

{{-- Hapus .content-wrapper disini karena sudah ada di layout --}}
<div class="container-fluid pt-4 pb-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title mb-0"><i class="fas fa-wallet me-2"></i> {{ $title }}</h1>
        <button class="btn btn-neon-action" data-toggle="modal" data-target="#addcashflow">
            <i class="fas fa-plus-circle me-2"></i> Record Transaction
        </button>
    </div>

    {{-- 1. FINANCIAL CARDS --}}
    <div class="row g-3 mb-4">
        {{-- Balance --}}
        <div class="col-md-4">
            <div class="finance-card fc-balance">
                <div class="fc-content">
                    <h6>Current Balance</h6>
                    <h3>{{ 'Rp '.number_format($income, 0, ',', '.') }}</h3>
                </div>
                <div class="fc-icon"><i class="fas fa-scale-balanced"></i></div>
            </div>
        </div>
        {{-- Cash In --}}
        <div class="col-md-4">
            <div class="finance-card fc-in">
                <div class="fc-content">
                    <h6>Total Cash In</h6>
                    <h3 class="text-success">{{ 'Rp '.number_format($cashin, 0, ',', '.') }}</h3>
                </div>
                <div class="fc-icon"><i class="fas fa-arrow-down"></i></div>
            </div>
        </div>
        {{-- Cash Out --}}
        <div class="col-md-4">
            <div class="finance-card fc-out">
                <div class="fc-content">
                    <h6>Total Cash Out</h6>
                    <h3 class="text-danger">{{ 'Rp '.number_format($cashout, 0, ',', '.') }}</h3>
                </div>
                <div class="fc-icon"><i class="fas fa-arrow-up"></i></div>
            </div>
        </div>
    </div>

    {{-- 2. FILTER BAR --}}
    <div class="filter-bar">
        <form action="/filtercashflow" method="GET" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-4">
                <label>Start Date</label>
                <input type="date" class="form-control form-control-cyber" name="startdate" value="{{ request('startdate') }}">
            </div>
            <div class="col-md-4">
                <label>End Date</label>
                <input type="date" class="form-control form-control-cyber" name="enddate" value="{{ request('enddate') }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-outline-info w-100" style="height: 45px; border-color: var(--info-neon); color: var(--info-neon);">
                    <i class="fas fa-filter me-2"></i> Filter Data
                </button>
            </div>
        </form>
    </div>

    {{-- 3. TABLE DATA --}}
    <div class="table-container">
        <table class="table table-cyber table-hover">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th>Transaction Name</th>
                    <th>Amount</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cash as $no => $ch)
                <tr>
                    <td>{{ $no + $cash->firstItem() }}</td>
                    <td class="fw-bold">{{ $ch->name }}</td>
                    <td style="font-family: 'Chakra Petch'; font-size: 1rem;">
                        {{ 'Rp '.number_format($ch->amount, 0, ',', '.') }}
                    </td>
                    <td>
                        <span class="{{ $ch->type=='Cash In' ? 'badge-in' : 'badge-out' }}">
                            {{ $ch->type }}
                        </span>
                    </td>
                    <td>{{ $ch->created_at->format('d M Y, H:i') }}</td>
                    <td class="text-center">
                        <div class="btn-group">
                            {{-- Contoh tombol delete (perlu implementasi delete route jika ingin fungsi jalan) --}}
                            <a class="btn btn-sm btn-outline-danger" href="#" title="Delete"><i class="fas fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="mt-4 d-flex justify-content-end">
        {{ $cash->links() }}
    </div>

</div>

{{-- MODAL ADD CASHFLOW --}}
<div class="modal fade" id="addcashflow" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-content-cyber">
            <div class="modal-header">
                <h5 class="modal-title" style="font-family: 'Chakra Petch'; font-weight: 700;">ADD TRANSACTION</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="/cashflowadd" method="POST">
                @csrf
                <div class="modal-body">
                    
                    <div class="form-group mb-3">
                        <label>Transaction Name</label>
                        <input type="text" class="form-control form-control-cyber" name="name" autocomplete="off" placeholder="e.g. Server Maintenance" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Amount (IDR)</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text input-group-text-dark">Rp</span>
                            </div>
                            <input type="text" class="form-control form-control-cyber" name="amount" autocomplete="off" placeholder="0" required>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label>Transaction Type</label>
                        <select class="custom-select form-control-cyber" name="type" required>
                            <option value="" selected disabled>Select Type...</option>
                            <option value="Cash In">Cash In (Income)</option>
                            <option value="Cash Out">Cash Out (Expense)</option>
                        </select>
                    </div>

                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-neon-action">Save Record</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection