@extends('dashboard.layouts.app')
@section('title', 'Galléris Digital Photo Album with QR Code for Guest')
@section('content')




    <div class="">
        @if ($folders->isEmpty())
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-10 mb-4">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body d-flex flex-column align-items-center text-center">

                            <h4 class="card-title fs-2 mb-2">Try Now</h4>

                            <p class="card-text mb-4" style="font-size: 1.0rem;">
                                Here you have the opportunity to try out how our platform works.
                                This trial gives you 7 days of access with limited data usage.
                                Downloads for images and videos are disabled.
                            </p>
                            <form action="{{ route('folder.client.store') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn active w-100 text-white" style="background: #435ebf">
                                    Create Event <i class="ms-2 bi bi-arrow-right"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        @else
            <div class="row justify-content-center">
                @foreach ($folders as $f)
                    <div class="col-12 col-sm-10 col-md-10 mb-4">
                        <div class="card d-md-flex flex-md-row rounded border overflow-hidden shadow-sm bg-white p-0">

                            <div class="d-none d-md-block flex-shrink-0"
                                style="width: 35%; max-width: 280px; height: 100%;">
                                <img src="{{ $f->thumbnail }}" alt="Thumbnail {{ $f->name }}"
                                    class="w-100 h-100 object-cover rounded-start">
                            </div>


                            <div class="d-block d-md-none p-3 pb-0">
                                <img src="{{ $f->thumbnail }}" alt="Thumbnail {{ $f->name }}" class="w-100 rounded"
                                    style="max-height: 200px; object-fit: cover;">
                            </div>


                            <div class="card-body d-flex flex-column justify-content-between p-4 flex-grow-1">

                                <div>
                                    <h5 class="font-weight-bold mb-1">{{ $f->name }}</h5>

                                    <p class="text-sm text-muted mb-2">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        {{ \Carbon\Carbon::parse($f->date)->format('d M Y') }}
                                    </p>


                                    <span class=" bg-primary text-light rounded-pill px-3 py-1"
                                        style="--bs-text-opacity: .5; font-size: 0.90em">Trial Event
                                    </span>
                                </div>

                                <div class="d-md-none mt-3">
                                    <a href="{{ route('home.show', $f->code) }}" class="btn btn-dark w-100">
                                        Open Event <i class="bi bi-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="d-none d-md-flex align-items-end p-4">
                                <a href="{{ route('home.show', $f->code) }}"
                                    class="btn text-white d-flex align-items-center justify-content-center"
                                    style="background: #435ebf">
                                    Open Event <i class="bi bi-arrow-right ms-2 "></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        @endif
    </div>



    {{-- Pricelist --}}
    @include('dashboard.client.partials.pricelist')

    {{-- Toggle Setting Bot --}}
    @include('dashboard.client.partials.chatbot')

@endsection



@push('scripts')
    <script>
        @if (session('success'))
            showToast(@json(session('success')), 'success');
        @endif

        @if (session('error'))
            showToast(@json(session('error')), 'error');
        @endif

        @if (session('warning'))
            showToast(@json(session('warning')), 'warning');
        @endif
    </script>
    {{-- Toggle --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const toggle = document.getElementById('waSettingToggle');
            const saveBtn = document.getElementById('saveWaSettingBtn');

            let initialValue = toggle.checked;

            toggle.addEventListener('change', function() {
                saveBtn.disabled = (toggle.checked === initialValue);
            });

            saveBtn.addEventListener('click', function() {
                saveBtn.disabled = true;

                fetch("{{ route('home.togglewa', $user->id) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            chatbot_status: toggle.checked ? 1 : 0
                        })
                    })
                    .then(res => {
                        if (!res.ok) throw new Error('Request gagal');
                        return res.json();
                    })
                    .then(data => {
                        initialValue = toggle.checked;
                        saveBtn.disabled = true;

                        showToast(data.message, 'success');



                    })
                    .catch(err => {
                        showToast(err.message, 'error');
                        saveBtn.disabled = false;
                    });
            });
        });
    </script>
@endpush
