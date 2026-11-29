@extends('layouts.app')

@section('title', 'Children')

@section('content')
    <div class="top">
        <div>
            <h2>Children</h2>
            <p>Simulated child profiles for the prototype</p>
        </div>
        <button class="btn-s" type="button" onclick="openChild()">+ Add child</button>
    </div>

    <div class="card">
        {{-- Search --}}
        <form class="searchbar" method="GET" action="{{ route('children.index') }}">
            <input name="q" value="{{ $q }}" placeholder="Search by name or ID">
            <button class="btn-s sage">Search</button>
        </form>

        <div class="wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Age group</th>
                        <th>Unusual behaviour</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($children as $c)
                        <tr>
                            <td>{{ $c->code }}</td>
                            <td>
                                <div class="person">
                                    <span class="av av-{{ $c->id % 5 }}">{{ mb_strtoupper(mb_substr($c->name, 0, 1)) }}</span>
                                    <b>{{ $c->name }}</b>
                                </div>
                            </td>
                            <td>{{ $c->age_group }}</td>
                            <td>{{ $c->behaviour ?: 'None noted' }}</td>
                            <td>
                                <span class="tag {{ $c->is_active ? 'active' : 'off' }}">
                                    {{ $c->is_active ? 'Active' : 'Deactivated' }}
                                </span>
                            </td>
                            <td style="white-space:nowrap">
                                <button class="btn-s soft" type="button" onclick="openChild(this)"
                                    data-url="{{ route('children.update', $c) }}" data-name="{{ $c->name }}"
                                    data-age="{{ $c->age_group }}" data-beh="{{ $c->behaviour }}">Edit</button>

                                <form method="POST" action="{{ route('children.toggle', $c) }}" style="display:inline">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn-s soft">{{ $c->is_active ? 'Deactivate' : 'Reactivate' }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">No children match your search.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Add / edit popup (one form used for both) --}}
    <div class="modalbg hidden" id="childBg">
        <form class="modal" id="childForm" method="POST" action="{{ route('children.store') }}">
            @csrf
            <input type="hidden" name="_method" value="PUT" id="fMethod" disabled>

            <h3 id="childTitle">Add child</h3>

            <label for="fName">Child name</label>
            <input id="fName" name="name" required>

            <label for="fAge">Age group</label>
            <select id="fAge" name="age_group">
                <option>Infant</option>
                <option>Toddler</option>
                <option>Preschool</option>
            </select>

            <label for="fBeh">Unusual behaviour (optional)</label>
            <textarea id="fBeh" name="behaviour" rows="3"></textarea>

            <div class="actions">
                <button type="button" class="btn-s soft" onclick="closeChild()">Cancel</button>
                <button class="btn-s sage">Save child</button>
            </div>
        </form>
    </div>

    <script>
        const childBg = document.getElementById('childBg');

        // No button given = add mode. A button given = edit mode.
        function openChild(btn) {
            const edit = !!btn;

            document.getElementById('childTitle').textContent = edit ? 'Edit child' : 'Add child';
            document.getElementById('childForm').action = edit ? btn.dataset.url : "{{ route('children.store') }}";
            document.getElementById('fMethod').disabled = !edit;   // PUT only when editing

            document.getElementById('fName').value = edit ? btn.dataset.name : '';
            document.getElementById('fAge').value = edit ? btn.dataset.age : 'Infant';
            document.getElementById('fBeh').value = edit ? btn.dataset.beh : '';

            childBg.classList.remove('hidden');
        }

        function closeChild() { childBg.classList.add('hidden'); }
    </script>
@endsection