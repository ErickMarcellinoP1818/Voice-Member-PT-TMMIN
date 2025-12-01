@extends('layouts.app')

@section('title', 'Create Voice')

@section('content')
<h1 class="mt-4 d-flex justify-content-between align-items-center">
    Create New Voice Record
    <a href="{{ route('voice.index') }}" class="btn btn-secondary">Back to List</a>
</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('voice.index') }}">Voice Progress</a></li>
    <li class="breadcrumb-item active">Create Voice</li>
</ol>

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-plus me-1"></i>
        Voice Information
    </div>
    <div class="card-body">
        <form action="{{ route('voice.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Debug information to check routes -->
            @if(config('app.debug'))
            <!-- <div class="alert alert-info mb-3">
                <strong>Form Action:</strong> {{ route('voice.store') }}
            </div> -->
            @endif

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="id_user" class="form-label">Nama</label>
                        <select name="s" id="s" class="form-select @error('id_user') is-invalid @enderror" disabled>
                            <option value="">Pilih Nama</option>
                            @foreach($users as $member)
                                <option value="{{ $member->id }}" class="disabled"
                                    {{ (old('id_user', auth()->id()) == $member->id) ? 'selected' : '' }}>
                                    {{ $member->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_user')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <input type="hidden" name="id_user" value="{{ auth()->id() }}">


                    <div class="mb-3">
                        <label for="id_category" class="form-label">Category</label>
                        <select name="id_category" id="id_category" class="form-select @error('id_category') is-invalid @enderror" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('id_category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('id_category')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div id=jenius class="mb-3">
                        <label for="jenis" class="form-label">Jenis</label>
                        <select name="jenis" id="jenis" class="form-select @error('jenis') is-invalid @enderror" >
                            <option value="">Pilih Jenis</option>
                            @foreach(['S', 'Q', 'P', 'C', 'HR'] as $item)
                            <option value="{{ $item }}" {{ old('jenis') == $item ? 'selected' : '' }}>
                                {{ $item }}
                            </option>
                            @endforeach
                        </select>
                        @error('jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3" id="lineInput">
                        <label for="line" class="form-label">Line</label>
                        <input type="text" name="line" id="line" class="form-control @error('line') is-invalid @enderror" value="{{ old('line') }}">
                        @error('line')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3" id="posInput">
                        <label for="pos" class="form-label">POS/Proses</label>
                        <input type="text" name="pos" id="pos" class="form-control @error('pos') is-invalid @enderror" value="{{ old('pos') }}">
                        @error('pos')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="issue" class="form-label">Issue</label>
                        <textarea name="issue" id="issue" class="form-control @error('issue') is-invalid @enderror" rows="3" required>{{ old('issue') }}</textarea>
                        @error('issue')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="idea" class="form-label">Idea/Solution</label>
                        <textarea name="idea" id="idea" class="form-control @error('idea') is-invalid @enderror" rows="3" required>{{ old('idea') }}</textarea>
                        @error('idea')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="schedule" class="form-label">Planning Date</label>
                        <input type="date" name="schedule" id="schedule" class="form-control @error('schedule') is-invalid @enderror" value="{{ old('schedule') }}"min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}">
                        <div id="scheduleHelp" class="form-text">Please select a valid date (YYYY-MM-DD)</div>
                        @error('schedule')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="scheduled" class="form-label">Due Date</label>
                        <input type="date" name="scheduled" id="scheduled" class="form-control @error('scheduled') is-invalid @enderror" value="{{ old('scheduled') }}"min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}">
                        <div id="scheduleHelp" class="form-text">Please select a valid date (YYYY-MM-DD)</div>
                        @error('scheduled')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="pic" class="form-label">Person In Charge (PIC)</label>
                        <input type="text" name="pic" id="pic" class="form-control @error('pic') is-invalid @enderror" value="{{ old('pic') }}">
                        @error('pic')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <input type="hidden" name="progress" value=1>

                    <div class="mb-3">
                        <label class="font-weight-bold">Gambar Before</label>
                        <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="picture_input" name="gambar">
                        @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="font-weight-bold">Gambar After</label>
                        <input type="file" class="form-control @error('gambarAfter') is-invalid @enderror" id="picture_input" name="gambarAfter">
                        @error('gambarAfter')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-success">Create Voice</button>
                <a href="{{ route('voice.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelector('form').addEventListener('submit', function() {
            return true;
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const categorySelect = document.getElementById('id_category');
        const posInputDiv = document.getElementById('posInput');
        const lineInputDiv = document.getElementById('lineInput');
        const jenisInputDiv = document.getElementById('jenius');
        const jenisSelect = document.getElementById('jenis');

        categorySelect.addEventListener('change', function () {
            if (this.value === '3') {
                
                posInputDiv.style.display = 'block';
                lineInputDiv.style.display = 'block';
                jenisInputDiv.style.display = 'none';
                jenisSelect.removeAttribute('required');

            } else {

                posInputDiv.style.display = 'none';
                lineInputDiv.style.display = 'none';
                jenisInputDiv.style.display = 'block';
                jenisSelect.setAttribute('required', 'required');
            
            }
        });
    });
</script>
@endsection
