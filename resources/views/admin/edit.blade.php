@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
<div style="margin-bottom: 40px;">
    <a href="{{ route('admin.products') }}" class="btn" style="background: var(--primary); color: #fff; text-decoration: none; font-size: 0.8rem; box-shadow: 4px 4px 0px #fff; border: 2px solid #fff; padding: 10px 20px;">CANCEL EDIT</a>
</div>

<div class="header">
    <h1>Edit<br>Product</h1>
</div>

<div class="vanta-card" style="max-width: 800px;">
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <div style="display: flex; flex-direction: column; gap: 8px; grid-column: 1 / -1;">
                <label style="font-weight: 700; text-transform: uppercase; font-size: 0.8rem;">Product Name</label>
                <input type="text" name="nama_barang" value="{{ $product->nama_barang }}" required style="padding: 12px; background: #000; border: 3px solid #fff; color: #fff; font-weight: 700;">
            </div>

            <div style="display: flex; flex-direction: column; gap: 8px; grid-column: 1 / -1;">
                <label style="font-weight: 700; text-transform: uppercase; font-size: 0.8rem;">Description</label>
                <textarea name="deskripsi" style="padding: 12px; background: #000; border: 3px solid #fff; color: #fff; min-height: 120px; font-family: inherit; font-weight: 500;">{{ $product->deskripsi }}</textarea>
            </div>

            <div style="display: flex; flex-direction: column; gap: 8px;">
                <label style="font-weight: 700; text-transform: uppercase; font-size: 0.8rem;">Price</label>
                <input  name="harga" value="{{ $product->harga }}" required style="padding: 12px; background: #000; border: 3px solid #fff; color: #fff; font-weight: 700;">
            </div>

            <div style="display: flex; flex-direction: column; gap: 8px;">
                <label style="font-weight: 700; text-transform: uppercase; font-size: 0.8rem;">Stock</label>
                <input  name="stok" value="{{ $product->stok }}" required style="padding: 12px; background: #000; border: 3px solid #fff; color: #fff; font-weight: 700;">
            </div>

            <div style="display: flex; flex-direction: column; gap: 10px; grid-column: 1 / -1; align-items: center; margin: 20px 0;">
                <label style="font-weight: 700; text-transform: uppercase; font-size: 0.8rem;">Image Update Source</label>
                <div style="display: flex; gap: 10px; width: 100%; max-width: 600px;">
                    <label class="radio-label active-btn" style="flex: 1; border: 3px solid #fff; padding: 12px; text-align: center; cursor: pointer; font-weight: 900; text-transform: uppercase; font-size: 0.7rem;">
                        <input type="radio" name="img_source" value="current" checked style="display: none;"> Keep Current
                    </label>
                    <label class="radio-label" style="flex: 1; border: 3px solid #fff; padding: 12px; text-align: center; cursor: pointer; font-weight: 900; text-transform: uppercase; font-size: 0.7rem;">
                        <input type="radio" name="img_source" value="file" style="display: none;"> New File
                    </label>
                    <label class="radio-label" style="flex: 1; border: 3px solid #fff; padding: 12px; text-align: center; cursor: pointer; font-weight: 900; text-transform: uppercase; font-size: 0.7rem;">
                        <input type="radio" name="img_source" value="url" style="display: none;"> New URL
                    </label>
                </div>
            </div>

            <div id="fileInputWrapper" style="display: none; flex-direction: column; gap: 8px; grid-column: 1 / -1;">
                <label style="font-weight: 700; text-transform: uppercase; font-size: 0.8rem;">Upload New Image</label>
                <label for="gambar_file" style="width: 100%; height: 120px; border: 4px dashed #fff; display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; gap: 10px;">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #fff;"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>
                    <span id="fileNameLabel" style="font-weight: 700; text-transform: uppercase; font-size: 0.8rem;">Upload image here</span>
                    <input type="file" name="gambar_file" id="gambar_file" style="display: none;" onchange="updateFileName(this)">
                </label>
            </div>

            <div id="urlInputWrapper" style="display: none; flex-direction: column; gap: 8px; grid-column: 1 / -1;">
                <label style="font-weight: 700; text-transform: uppercase; font-size: 0.8rem;">New Image URL</label>
                <input type="url" name="gambar_url" placeholder="https://..." style="padding: 12px; background: #000; border: 3px solid #fff; color: #fff;">
            </div>
        </div>

        <!-- Current Image Preview Wrapper -->
        <div id="currentImageWrapper" style="margin-top: 30px; border-top: 4px solid #fff; padding-top: 20px; display: flex; flex-direction: column; align-items: center;">
            <label style="font-weight: 700; text-transform: uppercase; font-size: 0.8rem; display: block; margin-bottom: 15px; text-align: center;">Current Product Image</label>
            <div style="width: 250px; height: 250px; border: 4px solid #fff; background: #000; overflow: hidden; box-shadow: 10px 10px 0px var(--primary);">
                @if(Str::startsWith($product->gambar, 'products/'))
                    <img src="{{ asset('storage/' . $product->gambar) }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <img src="{{ $product->gambar }}" style="width: 100%; height: 100%; object-fit: cover;">
                @endif
            </div>
        </div>

        <button type="submit" class="btn" style="width: 100%; margin-top: 40px; background: var(--primary); font-size: 1.2rem; padding: 20px;">Save Product Changes</button>
    </form>
</div>

<script>
    function updateFileName(input) {
        const label = document.getElementById('fileNameLabel');
        if (input.files && input.files[0]) {
            label.innerText = input.files[0].name;
            label.style.color = 'var(--primary)';
        }
    }

    function toggleInputs() {
        const source = document.querySelector('input[name="img_source"]:checked').value;
        document.getElementById('fileInputWrapper').style.display = (source === 'file') ? 'flex' : 'none';
        document.getElementById('urlInputWrapper').style.display = (source === 'url') ? 'flex' : 'none';
        document.getElementById('currentImageWrapper').style.display = (source === 'current') ? 'block' : 'none';
    }

    document.querySelectorAll('.radio-label').forEach(label => {
        label.onclick = function() {
            const name = this.querySelector('input').name;
            document.querySelectorAll(`input[name="${name}"]`).forEach(i => {
                i.parentElement.classList.remove('active-btn');
            });
            this.classList.add('active-btn');
            this.querySelector('input').checked = true;
            if (name === 'img_source') toggleInputs();
        }
    });
</script>

<style>
    .active-btn {
        background: #fff !important;
        color: #000 !important;
        box-shadow: 6px 6px 0px var(--primary) !important;
        transform: translate(-3px, -3px);
    }
    input:focus, textarea:focus { outline: none; border-color: var(--primary) !important; }
</style>
@endsection
