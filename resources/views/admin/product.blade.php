@extends('layouts.adminmain')

@section('content')
{{-- 1. LOAD FONTS --}}
<link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

{{-- 2. CSS CUSTOM PRODUCT PAGE --}}
<style>
    :root {
        --primary-neon: #8b5cf6;
        --secondary-neon: #d946ef;
        --success-neon: #34d399;
        --danger-neon: #ef4444;
        --dark-bg: #0f172a;
        --card-bg: #1e293b;
        --table-border: rgba(139, 92, 246, 0.2);
    }

    /* Override Content Wrapper */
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

    /* --- FILTER & ACTION BAR --- */
    .action-bar {
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(10px);
        padding: 20px; border-radius: 12px;
        border: 1px solid var(--table-border);
        margin-bottom: 20px;
    }

    .form-control-cyber, .custom-select-cyber {
        background: rgba(15, 23, 42, 0.8);
        border: 1px solid var(--table-border);
        color: #fff; border-radius: 6px;
    }
    .form-control-cyber:focus, .custom-select-cyber:focus {
        background: rgba(15, 23, 42, 1);
        border-color: var(--primary-neon);
        color: #fff; box-shadow: 0 0 5px rgba(139, 92, 246, 0.5);
    }

    .btn-neon {
        background: linear-gradient(90deg, var(--primary-neon), var(--secondary-neon));
        border: none; color: #fff; font-weight: 600;
        font-family: 'Chakra Petch'; text-transform: uppercase; letter-spacing: 1px;
        transition: 0.3s;
    }
    .btn-neon:hover {
        box-shadow: 0 0 15px rgba(139, 92, 246, 0.6); color: #fff; transform: translateY(-2px);
    }

    /* --- TABLE STYLE (FIX HOVER ISSUE) --- */
    .table-container {
        background: rgba(30, 41, 59, 0.5);
        border-radius: 12px; overflow: hidden;
        border: 1px solid var(--table-border);
    }
    .table-cyber {
        width: 100%; margin-bottom: 0;
        color: #e2e8f0;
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
        padding: 15px; vertical-align: middle;
        transition: 0.3s;
    }

    /* --- FIX HOVER TEXT COLOR --- */
    .table-hover tbody tr:hover {
        background-color: rgba(139, 92, 246, 0.15) !important; /* Warna ungu transparan */
        color: #ffffff !important; /* Paksa teks jadi PUTIH */
    }
    
    /* Pastikan sel (td) juga mengikuti warna putih saat di hover */
    .table-hover tbody tr:hover td {
        color: #ffffff !important;
        background-color: rgba(139, 92, 246, 0.15) !important;
    }

    /* --- MODAL STYLE --- */
    .modal-content-cyber {
        background: #1e293b; color: #fff;
        border: 1px solid var(--primary-neon);
        box-shadow: 0 0 30px rgba(0,0,0,0.5);
    }
    .modal-header { border-bottom: 1px solid rgba(255,255,255,0.1); }
    .modal-footer { border-top: 1px solid rgba(255,255,255,0.1); }
    .close { color: #fff; text-shadow: none; opacity: 0.8; }
    .close:hover { opacity: 1; color: var(--danger-neon); }

    /* Quantity Btn inside Modal */
    .btn-qty { background: #334155; border: 1px solid #475569; color: #fff; }
    .btn-qty:hover { background: var(--primary-neon); border-color: var(--primary-neon); }
</style>

<div class="container-fluid pt-4 pb-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title mb-0"><i class="fas fa-box-open me-2"></i> {{ $title }}</h1>
        <button class="btn btn-neon px-4 py-2" data-toggle="modal" data-target="#modaladdproduct">
            <i class="fas fa-plus me-2"></i> Add Product
        </button>
    </div>

    {{-- ACTION BAR (Filter & Search) --}}
    <div class="action-bar">
        <form action="/filterproduct" method="GET" id="filterform" class="row g-3 align-items-center">
            
            {{-- Filter Category --}}
            <div class="col-md-3">
                <label class="small text-muted mb-1">Filter Category</label>
                <select class="custom-select custom-select-cyber" name="filterproduct" onchange="this.form.submit()">
                    <option value="" selected>All Categories</option>
                    @foreach ($category as $ct)
                        <option value="{{ $ct->id }}" {{ $ct->id == request('filterproduct') ? 'selected' : ''}}>{{ $ct->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Limit --}}
            <div class="col-md-2">
                <label class="small text-muted mb-1">Show Entries</label>
                <select class="custom-select custom-select-cyber" id="limitselect" name="limit" onchange="this.form.submit()">
                    <option value="5" {{ request('limit') == 5 ? 'selected' : '' }}>5 Rows</option>
                    <option value="10" {{ request('limit') == 10 ? 'selected' : '' }}>10 Rows</option>
                    <option value="25" {{ request('limit') == 25 ? 'selected' : '' }}>25 Rows</option>
                    <option value="50" {{ request('limit') == 50 ? 'selected' : '' }}>50 Rows</option>
                </select>
            </div>

            {{-- Search --}}
            <div class="col-md-5 ms-auto">
                <label class="small text-muted mb-1">Search Product</label>
                <div class="input-group">
                    <input type="search" class="form-control form-control-cyber" placeholder="Type product name..." name="search" value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button class="btn btn-outline-secondary" type="submit" style="border-color: rgba(139,92,246,0.3); color: #ccc;">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>

        </form>
    </div>

    {{-- TABLE DATA --}}
    <div class="table-container">
        {{-- Tambahkan class 'table-hover' --}}
        <table class="table table-cyber table-hover">
            <thead>
                <tr>
                    <th scope="col" width="5%">#</th>
                    <th scope="col" width="25%">Product Name</th>
                    <th scope="col" width="20%">Category</th>
                    <th scope="col" width="20%">Price</th>
                    <th scope="col" width="10%">Stock</th>
                    <th scope="col" width="20%" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @if(count($data) > 0)
                    @foreach ($data as $no => $dt)
                    <tr>
                        <td>{{ $no + $data->firstItem() }}</td>
                        <td class="fw-bold">{{ $dt->name }}</td>
                        <td><span class="badge badge-info px-3 py-2" style="background: rgba(56, 189, 248, 0.2); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.4);">{{ $dt->category->name }}</span></td>
                        <td style="font-family: 'Chakra Petch'; font-size: 1.1rem; color: #34d399;">
                            {{ 'Rp '.number_format($dt->price, 0, ',', '.') }}
                        </td>
                        <td>
                            @if($dt->stock > 0)
                                <span class="text-success fw-bold">{{ $dt->stock }}</span>
                            @else
                                <span class="text-danger fw-bold">Out</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a class="btn btn-sm btn-outline-info" data-toggle="modal" href="#detail{{$dt->id}}" title="Detail"><i class="fas fa-eye"></i></a>
                                <a class="btn btn-sm btn-outline-warning" href="/editproduct/{{ $dt->id }}" title="Edit"><i class="fas fa-edit"></i></a>
                                <a class="btn btn-sm btn-outline-danger" href="/deleteproduct/{{ $dt->id }}" onclick="return confirm('Are you sure?')" title="Delete"><i class="fas fa-trash"></i></a>
                            </div>
                            @include('admin.modal.modaldetailproduct')
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No products found matching your criteria.</p>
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


{{-- MODAL ADD PRODUCT --}}
<div class="modal fade" id="modaladdproduct" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content modal-content-cyber">
            
            <div class="modal-header">
                <h5 class="modal-title" style="font-family: 'Chakra Petch'; font-weight: 700;">ADD NEW PRODUCT</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <form action="/storeproduct" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    
                    <div class="row">
                        {{-- Nama Produk --}}
                        <div class="col-md-6 form-group">
                            <label>Product Name</label>
                            <input type="text" class="form-control form-control-cyber" autocomplete="off" placeholder="Ex: Gaming Mouse X1" name="name" required>
                        </div>

                        {{-- Kategori --}}
                        <div class="col-md-6 form-group">
                            <label>Category</label>
                            <select class="custom-select custom-select-cyber" name="category_id" required>
                                <option value="" selected disabled>Select Category</option>
                                @foreach($category as $ct)
                                <option value="{{ $ct->id }}">{{ $ct->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control form-control-cyber" rows="3" placeholder="Enter product details..." name="description"></textarea>
                    </div>

                    <div class="row">
                        {{-- Harga --}}
                        <div class="col-md-6 form-group">
                            <label>Price (IDR)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-dark border-secondary text-light">Rp</span>
                                </div>
                                <input type="text" class="form-control form-control-cyber" placeholder="0" name="price" id="rupiahInput" autocomplete="off" required>
                            </div>
                        </div>

                        {{-- Stok (Quantity Logic) --}}
                        <div class="col-md-6 form-group">
                            <label>Stock Quantity</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <button type="button" class="btn btn-qty" id="btn-minus"><i class="fas fa-minus"></i></button>
                                </div>
                                <input type="text" name="stock" class="form-control text-center form-control-cyber" style="border-left: 0; border-right: 0;" id="quantity" value="1" readonly>
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-qty" id="btn-plus"><i class="fas fa-plus"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Upload Gambar --}}
                    <div class="form-group mt-2">
                        <label>Product Image</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile" name="image_path" required>
                            <label class="custom-file-label form-control-cyber" for="customFile" style="background: rgba(15, 23, 42, 0.8);">Choose file...</label>
                        </div>
                    </div>

                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="addproduct" class="btn btn-neon px-4"><i class="fas fa-save me-2"></i> Save Product</button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- SCRIPTS --}}
<script src="{{ asset('js/quantity.js') }}"></script>
{{-- bs-custom-file-input agar nama file muncul saat upload --}}
<script src="https://cdn.jsdelivr.net/npm/bs-custom-file-input/dist/bs-custom-file-input.min.js"></script>
<script>
    $(document).ready(function () {
        bsCustomFileInput.init();
    });
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/limit.js') }}"></script>
<script src="{{ asset('js/delete.js') }}"></script>

<script>
    @if(Session::has('addproduct'))
        toastr.success('{{ Session::get('addproduct') }}');
    @elseif(Session::has('deleteproduct'))
        toastr.success('{{ Session::get('deleteproduct') }}');
    @elseif(Session::has('updateproduct'))
        toastr.success('{{ Session::get('updateproduct') }}');
    @endif
</script>

@endsection