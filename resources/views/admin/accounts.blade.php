@extends('layouts.app')

@section('title', 'Manage Accounts')
@section('page-title', 'Staff Accounts')
@section('page-description', 'Manage login accounts for registrar staff.')

@section('content')

    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; margin-top: 20px;">

        <!-- ADD STAFF FORM -->
        <div class="window-card" style="height: fit-content;">
            <div class="window-header" style="padding-bottom: 10px; border-bottom: 1px solid var(--color-border);">
                <div>
                    <h3 style="margin: 0;">Add New Staff</h3>
                    <p style="font-size: 13px; color: var(--color-muted); margin-top: 5px;">Create a login for a window.</p>
                </div>
            </div>
            <div style="padding: 20px;">
                <form action="{{ route('admin.accounts.store') }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Staff Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Maria Clara" style="width: 100%; padding: 10px; border: 1px solid var(--color-border); border-radius: 6px;">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="maria@tcc.edu.ph" style="width: 100%; padding: 10px; border: 1px solid var(--color-border); border-radius: 6px;">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Password</label>
                        <input type="password" name="password" required placeholder="••••••••" style="width: 100%; padding: 10px; border: 1px solid var(--color-border); border-radius: 6px;">
                    </div>
                    @if($windows->isEmpty())
                        <div style="background: #fbf3e0; color: #8a5f10; padding: 12px; border-radius: 6px; margin-bottom: 15px; font-size: 13px;">
                            No windows exist yet. <a href="{{ route('admin.windows') }}" style="font-weight: bold; color: #8a5f10;">Add a window first</a>, then create the staff account.
                        </div>
                    @endif
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Assigned Window</label>
                        <select name="window_number" required style="width: 100%; padding: 10px; border: 1px solid var(--color-border); border-radius: 6px;">
                            @foreach($windows as $win)
                                <option value="{{ $win->window_number }}" {{ old('window_number') == $win->window_number ? 'selected' : '' }}>
                                    {{ $win->name }} (Window {{ $win->window_number }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="primary-button" style="width: 100%; justify-content: center;" {{ $windows->isEmpty() ? 'disabled' : '' }}>+ Create Staff Account</button>
                </form>
            </div>
        </div>

        <!-- STAFF LIST -->
        <div class="queue-panel">
            <div class="panel-header">
                <div><h2>Registered Staff</h2><p>Newest accounts appear at the top.</p></div>
            </div>
            <div class="table-wrapper">
                <table class="queue-table">
                    <thead><tr><th>NAME</th><th>EMAIL</th><th>WINDOW</th><th>ACTION</th></tr></thead>
                    <tbody>
                        @forelse($staff as $s)
                            <tr>
                                <td><strong>{{ $s->name }}</strong></td>
                                <td>{{ $s->email }}</td>
                                <td>
                                    @if($s->window_number)
                                        <span class="status-badge" style="background: var(--color-bg); color: var(--color-text); border: 1px solid var(--color-border);">Window {{ $s->window_number }}</span>
                                    @else
                                        <span class="status-badge" style="background: #fee2e2; color: #991b1b;">Not Assigned</span>
                                    @endif
                                </td>
                                <td style="white-space: nowrap;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                    <button type="button" class="update-staff-btn"
                                        data-id="{{ $s->id }}"
                                        data-name="{{ $s->name }}"
                                        data-email="{{ $s->email }}"
                                        data-window="{{ $s->window_number }}"
                                        data-action="{{ route('admin.accounts.update', $s->id) }}"
                                        style="background: none; border: none; color: #2563eb; cursor: pointer; font-weight: bold;">Update</button>
                                    <form action="{{ route('admin.accounts.delete', $s->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this account?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background: none; border: none; color: #dc2626; cursor: pointer; font-weight: bold;">Delete</button>
                                    </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align: center; padding: 20px;">No staff added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- UPDATE STAFF MODAL -->
    <div id="updateStaffModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; padding: 20px;">
        <div style="background: #fff; border-radius: 10px; width: 100%; max-width: 440px; max-height: 90vh; overflow-y: auto; padding: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.25);">
            <h3 style="margin: 0 0 4px;">Update Staff Account</h3>
            <p style="font-size: 13px; color: var(--color-muted); margin: 0 0 18px;">Edit the details below. Leave password blank to keep the current one.</p>
            <form id="updateStaffForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Staff Name</label>
                    <input type="text" name="name" id="updName" required style="width: 100%; padding: 10px; border: 1px solid var(--color-border); border-radius: 6px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Email</label>
                    <input type="email" name="email" id="updEmail" required style="width: 100%; padding: 10px; border: 1px solid var(--color-border); border-radius: 6px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">New Password <span style="font-weight: normal; color: var(--color-muted);">(optional)</span></label>
                    <input type="password" name="password" id="updPassword" minlength="6" placeholder="Leave blank to keep current" style="width: 100%; padding: 10px; border: 1px solid var(--color-border); border-radius: 6px;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Assigned Window</label>
                    <select name="window_number" id="updWindow" required style="width: 100%; padding: 10px; border: 1px solid var(--color-border); border-radius: 6px;">
                        @foreach($windows as $win)
                            <option value="{{ $win->window_number }}">{{ $win->name }} (Window {{ $win->window_number }})</option>
                        @endforeach
                    </select>
                </div>
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" id="updateStaffCancel" style="padding: 10px 16px; border: 1px solid var(--color-border); background: #fff; border-radius: 6px; cursor: pointer; font-weight: bold;">Cancel</button>
                    <button type="submit" class="primary-button">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    @if(session('account_created'))
        @php $created = session('account_created'); @endphp
        <!-- ACCOUNT CREATED CONFIRMATION MODAL -->
        <div id="accountCreatedModal" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1100; display: flex; align-items: center; justify-content: center; padding: 20px;">
            <div style="background: #fff; border-radius: 12px; width: 100%; max-width: 420px; padding: 28px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.25);">
                <div style="width: 60px; height: 60px; border-radius: 50%; background: #dcfce7; color: #166534; font-size: 32px; line-height: 60px; margin: 0 auto 14px; font-weight: bold;">&#10003;</div>
                <h3 style="margin: 0 0 8px;">Staff Account Created</h3>
                <p style="font-size: 14px; color: var(--color-muted); margin: 0 0 18px;">
                    <strong style="color: var(--color-text);">{{ $created['name'] }}</strong> has been added and assigned to Window {{ $created['window_number'] }}.
                </p>
                @if($created['email_sent'])
                    <div style="background: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; font-size: 13px; margin-bottom: 20px;">
                        The login credentials were sent to <strong>{{ $created['email'] }}</strong>.
                    </div>
                @else
                    <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; font-size: 13px; margin-bottom: 20px;">
                        The account was created, but the credentials email could not be sent to <strong>{{ $created['email'] }}</strong>.
                    </div>
                @endif
                <button type="button" id="accountCreatedClose" class="primary-button" style="width: 100%; justify-content: center;">OK</button>
            </div>
        </div>
        <script>
            (function () {
                var m = document.getElementById('accountCreatedModal');
                function closeCreated() { m.style.display = 'none'; }
                document.getElementById('accountCreatedClose').addEventListener('click', closeCreated);
                m.addEventListener('click', function (e) { if (e.target === m) closeCreated(); });
                document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeCreated(); });
            })();
        </script>
    @endif

    <script>
        (function () {
            var modal = document.getElementById('updateStaffModal');
            var form = document.getElementById('updateStaffForm');
            function closeModal() { modal.style.display = 'none'; }
            document.querySelectorAll('.update-staff-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    form.action = btn.dataset.action;
                    document.getElementById('updName').value = btn.dataset.name;
                    document.getElementById('updEmail').value = btn.dataset.email;
                    document.getElementById('updPassword').value = '';
                    document.getElementById('updWindow').value = btn.dataset.window;
                    modal.style.display = 'flex';
                });
            });
            document.getElementById('updateStaffCancel').addEventListener('click', closeModal);
            modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });
        })();
    </script>
@endsection