@extends('layouts.admin')

@section('title', 'Manajemen Produk')

@section('content')
<div class="header">
    <h1>Manage<br>Products</h1>
</div>

<div class="vanta-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2>Product List</h2>
        <button onclick="openModal()" class="btn btn-primary">+ Add Product</button>
    </div>

    @if(session('success'))
        <div style="background: var(--primary); color: #000; padding: 15px; font-weight: 700; margin-bottom: 20px; border: 3px solid #fff;">
            {{ session('success') }}
        </div>
    @endif

    <style>
        .vanta-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .vanta-table th {
            text-align: left;
            padding: 20px;
            text-transform: uppercase;
            font-weight: 900;
            letter-spacing: 1px;
            border-bottom: 4px solid #fff;
            color: #fff;
        }
        .vanta-table td {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            color: #fff;
            vertical-align: middle;
        }
        .vanta-table tr:hover {
            background: rgba(255,255,255,0.05);
        }
    </style>

    <table class="vanta-table">
        <thead>
            <tr>
                <th style="width: 45%;">Item</th>
                <th style="width: 20%;">Price</th>
                <th style="width: 15%;">Stock</th>
                <th style="width: 20%;">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr onclick="window.location='{{ route('admin.products.show', $product->id) }}'" style="cursor: pointer;">
                <td><strong>{{ $product->nama_barang }}</strong></td>
                <td>BTC {{ number_format($product->harga, 0, ',', '.') }}</td>
                <td>{{ $product->stok }}</td>
                <td onclick="event.stopPropagation()">
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn" style="padding: 5px 15px; font-size: 0.8rem; text-decoration: none; margin: 0;">Edit</a>
                        <button type="button" onclick="confirmDelete(event, '{{ route('admin.products.destroy', $product->id) }}')" class="btn" style="padding: 5px 15px; font-size: 0.8rem; background: var(--primary); box-shadow: 3px 3px 0px var(--text); margin: 0; color: var(--text);">Delete</button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 40px;">No products yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Product Modal -->
<div id="productModal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 9999; justify-content: center; align-items: center; overflow-y: auto; padding: 40px 0;">
    <div class="vanta-card" style="max-width: 600px; width: 90%; background: #111; position: relative; margin: auto;">
        <h2 style="font-size: 2.5rem; text-transform: uppercase; margin-bottom: 30px;">Add New<br>Product</h2>
        
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div style="display: flex; flex-direction: column; gap: 8px; grid-column: 1 / -1;">
                    <label style="font-weight: 700; text-transform: uppercase; font-size: 0.8rem;">Product Name</label>
                    <input type="text" name="nama_barang" required style="padding: 12px; background: #000; border: 3px solid #fff; color: #fff;">
                </div>

                <div style="display: flex; flex-direction: column; gap: 8px; grid-column: 1 / -1;">
                    <label style="font-weight: 700; text-transform: uppercase; font-size: 0.8rem;">Description</label>
                    <textarea name="deskripsi" style="padding: 12px; background: #000; border: 3px solid #fff; color: #fff; min-height: 100px; font-family: inherit;"></textarea>
                </div>

                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <label style="font-weight: 700; text-transform: uppercase; font-size: 0.8rem;">Price</label>
                    <input name="harga" required style="padding: 12px; background: #000; border: 3px solid #fff; color: #fff;">
                </div>

                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <label style="font-weight: 700; text-transform: uppercase; font-size: 0.8rem;">Stock</label>
                    <input name="stok" required style="padding: 12px; background: #000; border: 3px solid #fff; color: #fff;">
                </div>

                <div style="display: flex; flex-direction: column; gap: 8px; grid-column: 1 / -1; align-items: center; margin: 10px 0;">
                    <label style="font-weight: 700; text-transform: uppercase; font-size: 0.8rem;">Image Source</label>
                    <div style="display: flex; gap: 10px; width: 100%; max-width: 400px;">
                        <label class="radio-label" style="flex: 1; border: 3px solid #fff; padding: 10px; text-align: center; cursor: pointer; font-weight: 700;">
                            <input type="radio" name="img_source" value="file" checked onchange="toggleImgInput()" style="display: none;"> FILE
                        </label>
                        <label class="radio-label" style="flex: 1; border: 3px solid #fff; padding: 10px; text-align: center; cursor: pointer; font-weight: 700;">
                            <input type="radio" name="img_source" value="url" onchange="toggleImgInput()" style="display: none;"> URL
                        </label>
                    </div>
                </div>

                <div id="fileInputWrapper" style="display: flex; flex-direction: column; gap: 8px; grid-column: 1 / -1;">
                    <label style="font-weight: 700; text-transform: uppercase; font-size: 0.8rem;">Upload Image</label>
                    <label for="gambar_file" style="width: 100%; height: 150px; border: 4px dashed #fff; display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; gap: 10px;" onmouseover="this.style.borderColor='var(--primary)'; this.style.background='rgba(168, 85, 247, 0.1)'" onmouseout="this.style.borderColor='#fff'; this.style.background='transparent'">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #fff;">
                            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                            <circle cx="12" cy="13" r="4"></circle>
                        </svg>
                        <span id="fileNameLabel" style="font-weight: 700; text-transform: uppercase; font-size: 0.9rem;">Upload image here</span>
                        <input type="file" name="gambar_file" id="gambar_file" style="display: none;" onchange="updateFileName(this)">
                    </label>
                </div>

                <div id="urlInputWrapper" style="display: none; flex-direction: column; gap: 8px; grid-column: 1 / -1;">
                    <label style="font-weight: 700; text-transform: uppercase; font-size: 0.8rem;">Image URL</label>
                    <input type="url" name="gambar_url" placeholder="https://..." style="padding: 12px; background: #000; border: 3px solid #fff; color: #fff;">
                </div>
            </div>

            <div style="display: flex; gap: 20px; margin-top: 30px;">
                <button type="button" onclick="closeModal()" class="btn" style="flex: 1;">Cancel</button>
                <button type="submit" class="btn btn-primary" style="flex: 1; background: var(--primary);">Save Product</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('productModal').style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('productModal').style.display = 'none';
    }

    function updateFileName(input) {
        const label = document.getElementById('fileNameLabel');
        if (input.files && input.files[0]) {
            label.innerText = input.files[0].name;
            label.style.color = 'var(--primary)';
        } else {
            label.innerText = 'Upload image here';
            label.style.color = '#fff';
        }
    }

    function toggleImgInput() {
        const source = document.querySelector('input[name="img_source"]:checked').value;
        const fileWrapper = document.getElementById('fileInputWrapper');
        const urlWrapper = document.getElementById('urlInputWrapper');
        
        if (source === 'file') {
            fileWrapper.style.display = 'flex';
            urlWrapper.style.display = 'none';
        } else {
            fileWrapper.style.display = 'none';
            urlWrapper.style.display = 'flex';
        }
    }

    // Modal behavior for radio buttons (Source & Payment)
    function setupRadioButtons(name) {
        document.querySelectorAll(`input[name="${name}"]`).forEach(input => {
            const parent = input.parentElement;
            
            // Initial UI Sync
            if (input.checked) {
                parent.classList.add('active-btn');
            }

            parent.onclick = function() {
                // Remove active from all siblings
                document.querySelectorAll(`input[name="${name}"]`).forEach(i => {
                    i.parentElement.classList.remove('active-btn');
                });
                
                // Add active to current
                this.classList.add('active-btn');
                this.querySelector('input').checked = true;
                
                if (name === 'img_source') toggleImgInput();
            }
        });
    }

    // Set initial states
    window.onload = function() {
        setupRadioButtons('img_source');
        setupRadioButtons('jenis_pembayaran');
    }

    // Delete Modal Logic
    function confirmDelete(e, url) {
        e.preventDefault();
        e.stopPropagation();
        document.getElementById('deleteForm').action = url;
        document.getElementById('deleteModal').style.display = 'flex';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }

    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        let modal = document.getElementById('deleteModal');
        let productModal = document.getElementById('productModal');
        if (event.target == modal) {
            closeDeleteModal();
        }
        if (event.target == productModal) {
            closeModal();
        }
    });
</script>

<!-- Custom Brutalist Delete Modal -->
<div id="deleteModal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 9999; justify-content: center; align-items: center;">
    <div style="background: #111; border: 4px solid #fff; padding: 40px; max-width: 450px; width: 90%; box-shadow: 15px 15px 0px var(--primary); position: relative;">
        <h2 style="font-size: 2.5rem; text-transform: uppercase; margin-bottom: 20px; line-height: 1;">Delete<br>Product?</h2>
        <p style="margin-bottom: 30px; opacity: 0.8; font-weight: 700;">This action is permanent and cannot be undone.</p>
        <div style="display: flex; gap: 20px;">
            <button onclick="closeDeleteModal()" type="button" class="btn" style="flex: 1; margin: 0;">Cancel</button>
            <form id="deleteForm" action="" method="POST" style="flex: 1;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn" style="width: 100%; margin: 0; background: var(--primary); color: #fff; border-color: #fff; box-shadow: 4px 4px 0px var(--primary);">Yes, Delete</button>
            </form>
        </div>
    </div>
</div>

<style>
    /* Radio Button Active State */
    .active-btn {
        background: #fff !important;
        color: #000 !important;
        box-shadow: 6px 6px 0px var(--primary) !important;
        transform: translate(-3px, -3px);
        border-color: #fff !important;
    }

    /* Ensure the modal content scrolls if it's too long */
    #productModal {
        align-items: flex-start;
    }
    textarea:focus, input:focus, select:focus {
        outline: none;
        border-color: var(--primary) !important;
    }
</style>
@endsection
