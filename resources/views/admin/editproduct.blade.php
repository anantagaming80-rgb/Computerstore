@extends('layouts.adminmain')

@section('content')
{{-- 1. LOAD FONTS --}}
<link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

{{-- 2. CSS CUSTOM EDIT PAGE --}}
<style>
    :root {
        --primary-neon: #8b5cf6;
        --secondary-neon: #d946ef;
        --dark-bg: #0f172a;
        --card-bg: #1e293b;
        --input-bg: rgba(15, 23, 42, 0.8);
        --border-color: rgba(139, 92, 246, 0.3);
    }

    /* Override Content Wrapper */
    .content-wrapper {
        background: var(--dark-bg) !important;
        color: #f3f4f6;
        font-family: 'Poppins', sans-serif;
    }

    .page-title {
        font-family: 'Chakra Petch', sans-serif;
        font-weight: 700; text-transform: uppercase; margin-bottom: 30px;
        color: #fff; text-shadow: 0 0 10px rgba(139, 92, 246, 0.5);
    }

    /* Card Form Style */
    .card-cyber {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        box-shadow: 0 0 20px rgba(0,0,0,0.3);
        overflow: hidden;
    }

    /* TAMBAHAN: Fix Input Readonly (Stok) */
    .form-control-cyber[readonly] {
        background-color: rgba(15, 23, 42, 0.8) !important; /* Paksa tetap gelap */
        color: #fff !important; /* Teks tetap putih */
        border-color: var(--border-color);
        opacity: 1; /* Mencegah transparansi default browser */
    }
    
    .card-header-cyber {
        background: rgba(139, 92, 246, 0.1);
        border-bottom: 1px solid var(--border-color);
        padding: 15px 25px;
    }
    
    .form-control-cyber, .custom-select-cyber {
        background: var(--input-bg);
        border: 1px solid var(--border-color);
        color: #fff; border-radius: 6px; padding: 10px 15px;
    }
    .form-control-cyber:focus, .custom-select-cyber:focus {
        background: #0f172a; border-color: var(--primary-neon);
        color: #fff; box-shadow: 0 0 8px rgba(139, 92, 246, 0.4);
    }
    
    label { font-size: 0.9rem; color: #94a3b8; margin-bottom: 8px; display: block; }

    /* Quantity Button */
    .btn-qty { background: #334155; border: 1px solid #475569; color: #fff; width: 40px; transition: 0.3s; }
    .btn-qty:hover { background: var(--primary-neon); border-color: var(--primary-neon); color: #fff; }

    /* Image Preview Box */
    .img-preview-box {
        background: #0f172a; border: 1px dashed var(--border-color);
        border-radius: 8px; padding: 10px; text-align: center; margin-bottom: 15px;
    }
    .img-preview-box img { max-height: 150px; object-fit: contain; }

    /* Submit Button */
    .btn-neon-save {
        background: linear-gradient(90deg, var(--primary-neon), var(--secondary-neon));
        border: none; color: #fff; font-weight: 600; padding: 12px 30px;
        font-family: 'Chakra Petch'; text-transform: uppercase; letter-spacing: 1px;
        width: 100%; border-radius: 6px; transition: 0.3s;
    }
    .btn-neon-save:hover {
        box-shadow: 0 0 20px rgba(139, 92, 246, 0.6); transform: translateY(-2px); color: #fff;
    }
    .btn-back {
        background: transparent; border: 1px solid #64748b; color: #94a3b8; padding: 12px 30px; width: 100%; border-radius: 6px;
    }
    .btn-back:hover { border-color: #fff; color: #fff; background: rgba(255,255,255,0.05); }
</style>

{{-- Hapus .content-wrapper disini karena sudah ada di layout --}}
<div class="container pt-5 pb-5" style="max-width: 900px;">
    
    <div class="d-flex align-items-center mb-4">
        <a href="/adminproduct" class="text-secondary mr-3" style="font-size: 1.5rem;"><i class="fas fa-arrow-left"></i></a>
        <h1 class="page-title mb-0">Edit Product</h1>
    </div>

    <div class="card-cyber">
        <div class="card-header-cyber">
            <h5 class="mb-0 text-white" style="font-family: 'Chakra Petch';"><i class="fas fa-edit mr-2 text-primary"></i> Product Information</h5>
        </div>
        
        <div class="card-body p-4">
            <form action="/updateproduct/{{ $data->id }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    {{-- KOLOM KIRI --}}
                    <div class="col-md-7">
                        {{-- Nama Produk --}}
                        <div class="form-group mb-4">
                            <label>Product Name</label>
                            <input type="text" class="form-control form-control-cyber" autocomplete="off" placeholder="Enter Product Name" name="name" value="{{ $data->name }}" required>
                        </div>

                        {{-- Kategori --}}
                        <div class="form-group mb-4">
                            <label>Category</label>
                            <select class="custom-select custom-select-cyber" name="category_id" required>
                                <option value="{{ $data->category_id }}" selected class="bg-secondary">{{ $data->category->name }} (Current)</option>
                                @foreach($category as $ct)
                                    @if($ct->id != $data->category_id)
                                        <option value="{{ $ct->id }}">{{ $ct->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        {{-- Deskripsi --}}
                        <div class="form-group mb-4">
                            <label>Description</label>
                            <textarea class="form-control form-control-cyber" rows="4" placeholder="Enter Product Description" name="description" required>{{ $data->description }}</textarea>
                        </div>

                        {{-- Harga & Stok (Grid) --}}
                        <div class="row">
                            <div class="col-md-6 form-group mb-4">
                                <label>Price (IDR)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-dark border-secondary text-light">Rp</span>
                                    </div>
                                    <input type="text" class="form-control form-control-cyber" placeholder="0" name="price" id="rupiahInput" autocomplete="off" value="{{ number_format($data->price, 0, ',', '.') }}" required>
                                </div>
                            </div>

                            <div class="col-md-6 form-group mb-4">
                                <label>Stock</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <button type="button" class="btn btn-qty" id="btn-minus"><i class="fas fa-minus"></i></button>
                                    </div>
                                    <input type="text" name="stock" class="form-control text-center form-control-cyber" style="border-left: 0; border-right: 0;" id="quantity" value="{{ $data->stock }}" readonly>
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-qty" id="btn-plus"><i class="fas fa-plus"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- KOLOM KANAN (GAMBAR) --}}
                    <div class="col-md-5">
                        <div class="form-group">
                            <label>Product Image</label>
                            
                            {{-- Preview Gambar Lama --}}
                            <div class="img-preview-box">
                                <p class="text-muted small mb-2">Current Image:</p>
                                <img src="{{ asset('img/product/'. $data->image_path)}}" alt="Product Image" class="img-fluid rounded">
                            </div>

                            {{-- Input Gambar Baru --}}
                            <div class="custom-file mt-3">
                                <input type="file" class="custom-file-input" id="customFile" name="image_path">
                                <label class="custom-file-label form-control-cyber" for="customFile" style="background: rgba(15, 23, 42, 0.8); overflow: hidden;">Change Image...</label>
                                <small class="text-muted mt-2 d-block">*Leave blank if you don't want to change the image.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <hr style="border-color: rgba(255,255,255,0.1); margin: 30px 0;">

                {{-- Action Buttons --}}
                <div class="row">
                    <div class="col-md-6 mb-2 mb-md-0">
                        <a href="/adminproduct" class="btn btn-back text-center">Cancel</a>
                    </div>
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-neon-save">Update Product <i class="fas fa-check-circle ml-2"></i></button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- SCRIPTS --}}
<script src="{{ asset('js/quantity.js') }}"></script>
{{-- Script agar nama file muncul saat upload --}}
<script src="https://cdn.jsdelivr.net/npm/bs-custom-file-input/dist/bs-custom-file-input.min.js"></script>
<script>
    $(document).ready(function () {
        bsCustomFileInput.init();
    });
    
    // Script Format Rupiah (Opsional, jika Anda belum punya di layout utama)
    var rupiah = document.getElementById('rupiahInput');
    if(rupiah){
        rupiah.addEventListener('keyup', function(e){
            // tambahkan 'Rp.' pada saat form di ketik
            // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
            rupiah.value = formatRupiah(this.value, '');
        });
    }
    
    function formatRupiah(angka, prefix){
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
        split   		= number_string.split(','),
        sisa     		= split[0].length % 3,
        rupiah     		= split[0].substr(0, sisa),
        ribuan     		= split[0].substr(sisa).match(/\d{3}/gi);
    
        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if(ribuan){
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
    
        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? rupiah : '');
    }
</script>

@endsection