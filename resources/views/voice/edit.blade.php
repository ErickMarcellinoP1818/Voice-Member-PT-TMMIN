@extends('layouts.app')

@section('title', 'Edit Voice')

@section('content')
<h1 class="mt-4 d-flex justify-content-between align-items-center">
    Edit Voice Record
    <a href="{{ route('voice.index') }}" class="btn btn-secondary">Back to List</a>
</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('voice.index') }}">Voice Progress</a></li>
    <li class="breadcrumb-item active">Edit Voice</li>
</ol>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-edit me-1"></i>
        Edit Voice Information
    </div>
    <div class="card-body">
        <form action="{{ route('voice.update', $voice->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="id_user" class="form-label">Nama</label>
                        <select name="s" id="s" class="form-select @error('s') is-invalid @enderror"  disabled>
                            <option value="">Select Team Member</option>
                            @foreach($user as $member)
                            <option value="{{ $member->id }}" {{ $voice->id_user == $member->id ? 'selected' : '' }}>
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
                        <label for="id_categori" class="form-label">Category</label>
                        <select name="id_categori" id="id_categori" class="form-select @error('id_categori') is-invalid @enderror" disabled>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $voice->id_category == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('id_category')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <input type="hidden" name="id_category" value="{{ $voice->id_category }}">
                    <div id="jenius" class="mb-3">
                        <label for="jenis" class="form-label">Jenis</label>
                        <select name="s" id="s" class="form-select @error('s') is-invalid @enderror" disabled>
                            <option value="">Pilih Jenis</option>
                            @foreach(['S', 'Q', 'P', 'C', 'HR'] as $item)
                                <option value="{{ $item }}" {{ $voice->jenis == $item ? 'selected' : '' }}>
                                    {{ $item }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <input type="hidden" name="jenis" value="{{ $voice->jenis }}">

                    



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
                        <textarea name="issue" id="issue" class="form-control @error('issue') is-invalid @enderror" rows="3" required>{{ $voice->issue }}</textarea>
                        @error('issue')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="idea" class="form-label">Idea/Solution</label>
                        <textarea name="idea" id="idea" class="form-control @error('idea') is-invalid @enderror" rows="3" required>{{ $voice->idea }}</textarea>
                        @error('idea')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        @if(!$voice->schedule)
                        <div>
                            <label for="schedule" class="form-label">Schedule (Date)</label>
                        </div>
                        @endif
                    <input
                        type="date"
                        name="schedule"
                        id="schedule"
                        class="form-control @error('schedule') is-invalid @enderror"
                        value="{{ optional($voice->schedule)->format('Y-m-d') }}"
                        style="{{ $voice->schedule ? 'display:none;' : '' }}"
                        min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}"

                    >
                    @error('schedule')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                    <div class="mb-3">
                        <div>
                            <label for="scheduled" class="form-label">Due Schedule (Date)</label>
                        </div>
                    <input
                        type="date"
                        name="scheduled"
                        id="scheduled"
                        class="form-control @error('scheduled') is-invalid @enderror"
                        value="{{ optional($voice->donesch)->format('Y-m-d') }}"
                        style="{{ $voice->donesch ? 'display:none;' : '' }}"
                        min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}"

                    >
                    @error('schedule')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                    <div class="mb-3">
                        <label for="pic" class="form-label">Person In Charge (PIC)</label>
                        <input type="text" name="pic" id="pic" class="form-control @error('pic') is-invalid @enderror" value="{{ $voice->pic }}">
                        @error('pic')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="progress" class="form-label">Progress Status</label>
                        <select name="progress" id="progress" class="form-select @error('progress') is-invalid @enderror" required>
                            <option value="1" {{ $voice->progress == 1 ? 'selected' : '' }}>Issue (25%)</option>
                            <option value="2" {{ $voice->progress == 2 ? 'selected' : '' }}>Root Cause Found (50%)</option>
                            <option value="3" {{ $voice->progress == 3 ? 'selected' : '' }}>Follow Up (75%)</option>
                            <option value="4" {{ $voice->progress == 4 ? 'selected' : '' }}>Closed (100%)</option>
                        </select>
                        @error('progress')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div calss="mb-3">
                        <label calss="font-weight-bold">Gambar Before</label>
                        <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="picture_input" name="gambar">
                        @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div calss="mb-3">
                        <label calss="font-weight-bold">Gambar After</label>
                        <input type="file" class="form-control @error('gambarAfter') is-invalid @enderror" id="gambarAfter" name="gambarAfter">
                        @error('gambarAfter')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @if(Auth::user()->isAdmin() || Auth::user()->isSuperAdmin())
                        @if($voice->id_category === 3)
                            <div class="mb-3">
                            <label class="font-weight-bold">Score</label>
                            <input type="number" class="form-control {{ $errors->has('score') ? 'is-invalid' : '' }}"
                                name="score" value="{{ old('score', $voice->score ?? 0) }}" min="0" max="100">
                            @if($errors->has('score'))
                                <div class="invalid-feedback">{{ $errors->first('score') }}</div>
                            @endif
                        @else
                            <div class="mb-3">
                                <label class="font-weight-bold">Reward</label>
                                <input type="number" class="form-control @error('reward') is-invalid @enderror" id="reward" name="reward" value="{{ old('reward', $voice->reward) }}" min="0">
                                @error('reward')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif
                    @endif
                </div>
            </div>



            <div class="mt-4">
                <button type="submit" class="btn btn-success">Update Voice</button>
                <a href="{{ route('voice.index', ['id' => $voice->id_category]) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    const posInputDiv = document.getElementById('posInput');
    const lineInputDiv = document.getElementById('lineInput');
        const jenisInputDiv = document.getElementById('jenius')


    // Ambil nilai dari form (old value atau default)
    const selectedCategory = "{{ old('id_category', $voice->id_category) }}";

    // Tampilkan atau sembunyikan input sesuai dengan kategori yang terpilih
    if (selectedCategory === '3') {
        posInputDiv.style.display = 'block';
        lineInputDiv.style.display = 'block';
        jenisInputDiv.style.display = 'none';

    } else {
        posInputDiv.style.display = 'none';
        lineInputDiv.style.display = 'none';
        jenisInputDiv.style.display = 'block';

    }

    // Tambahkan listener jika user mengubah pilihan kategori saat ini

});
</script>
@endsection
