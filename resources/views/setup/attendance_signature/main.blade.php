@extends('layouts.layout')

@section('main-content')
    {{-- Add Button / Form --}}
<div class="card-box" style="padding: 25px;">

    <h2 class="card-title" style="font-size: 32px; font-weight: 700; margin-bottom: 25px;">
        {{ $name }}
    </h2>

    <div class="form-row" style="gap: 10px; flex-wrap: wrap;">
        <div class="form-column" style="padding: 10px; width: 200px;">
            <label class="input-label"><h3>Attendance Date</h3></label>
            <input type="date" id="attendance_date" class="form-input" value="{{ date('Y-m-d') }}">
        </div>

        <div class="form-column" style="padding: 10px; width: 200px;">
            <label class="input-label"><h3>Select Event</h3></label>
            <select id="event" class="form-input">
                <option value="">-- Select Event --</option>
                @foreach(App\Models\Event::all() as $event)
                    <option value="{{ $event->id }}">{{ $event->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-column" style="padding: 10px; width: 70%;">

            {{-- <label class="input-label">Registration Numbers</label> --}}

            {{-- Wider height, smaller width --}}
            <textarea id="reg_nos"
                      class="form-input"
                      rows="8"
                      style="width: 100%; max-width: 550px; height: 160px; font-size: 15px;"
                      placeholder="Reg_no"></textarea>
        </div>
    </div>

    <div class="btn-row" style="margin-top: 20px;">
        <button class="btn-blue" id="processBtn" style="padding: 10px 22px;">
            <i class="fa-solid fa-check"></i> Process
        </button>
    </div>

    <div id="result" class="mt-3"></div>

</div>

    {{-- JS --}}
    <script src="{{ asset('js/ajax/admin_setup/attendance_signature.js') }}"></script>
@endsection
