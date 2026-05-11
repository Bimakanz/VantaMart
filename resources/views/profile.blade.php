@extends('layouts.user')

@section('title', 'Profil Saya')

@section('content')
<div class="header">
    <h1>Member<br>Profile</h1>
</div>

<div style="display: grid; grid-template-columns: 300px 1fr; gap: 40px;">
    <!-- Profile Info -->
    <div class="vanta-card" style="text-align: center;">
        <div style="width: 150px; height: 150px; background: var(--primary); border: 4px solid #fff; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; font-size: 4rem; font-weight: 900; box-shadow: 10px 10px 0px #fff; color: #000;">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <h2 style="text-transform: uppercase;">{{ auth()->user()->name }}</h2>
        <p style="opacity: 0.7; margin-bottom: 20px;">{{ auth()->user()->email }}</p>
        <span style="display: inline-block; padding: 5px 15px; border: 2px solid #fff; font-weight: 700; text-transform: uppercase; font-size: 0.8rem;">
            {{ auth()->user()->role }}
        </span>
    </div>

    <!-- Account Details -->
    <div class="vanta-card">
        <h2 style="text-transform: uppercase; margin-bottom: 30px; border-bottom: 4px solid #fff; display: inline-block;">Account Details</h2>
        
        <form id="profileForm" action="{{ route('profile.update') }}" method="POST" style="display: flex; flex-direction: column; gap: 25px;">
            @csrf
            @method('PATCH')
            
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <label style="font-weight: 900; text-transform: uppercase; font-size: 0.7rem; opacity: 0.6;">Full Name</label>
                <input type="text" name="name" value="{{ auth()->user()->name }}" class="profile-input" readonly 
                       style="padding: 15px; background: #000; border: 3px solid #fff; color: #fff; font-weight: 700; transition: all 0.2s;">
            </div>

            <div style="display: flex; flex-direction: column; gap: 8px;">
                <label style="font-weight: 900; text-transform: uppercase; font-size: 0.7rem; opacity: 0.6;">Shipping Address</label>
                <textarea name="alamat" class="profile-input" readonly 
                          style="padding: 15px; background: #000; border: 3px solid #fff; color: #fff; font-weight: 700; min-height: 100px; resize: vertical;">{{ auth()->user()->alamat }}</textarea>
            </div>

            <div style="display: flex; flex-direction: column; gap: 8px;">
                <label style="font-weight: 900; text-transform: uppercase; font-size: 0.7rem; opacity: 0.6;">TikTok Account</label>
                <input type="text" name="tiktok" value="{{ auth()->user()->tiktok }}" class="profile-input" readonly 
                       style="padding: 15px; background: #000; border: 3px solid #fff; color: #fff; font-weight: 700;" placeholder="@username">
            </div>

            <!-- Action Buttons -->
            <div id="defaultActions">
                <div style="background: var(--primary); display: inline-block;">
                    <button type="button" id="editBtn" style="background: #fff; color: #000; border: 3px solid #000; padding: 15px 40px; font-weight: 900; text-transform: uppercase; letter-spacing: 2px; transform: translate(-6px, -6px); cursor: pointer; width: 100%;">
                        Edit Profile
                    </button>
                </div>
            </div>

            <div id="editActions" style="display: none; gap: 20px;">
                <div style="background: var(--primary); flex: 1;">
                    <button type="button" id="cancelBtn" style="background: #fff; color: #000; border: 3px solid #000; padding: 15px; font-weight: 900; text-transform: uppercase; transform: translate(-6px, -6px); cursor: pointer; width: 100%;">
                        Cancel
                    </button>
                </div>
                <div style="background: #fff; flex: 2;">
                    <button type="submit" style="background: var(--primary); color: #000; border: 3px solid #fff; padding: 15px; font-weight: 900; text-transform: uppercase; transform: translate(-6px, -6px); cursor: pointer; width: 100%;">
                        Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    .profile-input[readonly] {
        opacity: 0.5;
        border-color: #333 !important;
        cursor: not-allowed;
    }
    .profile-input:not([readonly]):focus {
        border-color: var(--primary) !important;
        outline: none;
        box-shadow: 0 0 15px var(--primary);
    }
</style>

<script>
    const editBtn = document.getElementById('editBtn');
    const cancelBtn = document.getElementById('cancelBtn');
    const defaultActions = document.getElementById('defaultActions');
    const editActions = document.getElementById('editActions');
    const inputs = document.querySelectorAll('.profile-input');

    editBtn.addEventListener('click', () => {
        inputs.forEach(input => {
            input.removeAttribute('readonly');
            input.style.opacity = '1';
        });
        defaultActions.style.display = 'none';
        editActions.style.display = 'flex';
    });

    cancelBtn.addEventListener('click', () => {
        inputs.forEach(input => {
            input.setAttribute('readonly', true);
            input.style.opacity = '0.5';
        });
        defaultActions.style.display = 'block';
        editActions.style.display = 'none';
        // Reset values by reloading or simple manual reset if needed
        location.reload(); 
    });
</script>
@endsection
