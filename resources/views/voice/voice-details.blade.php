<div class="modal-body">
    <!-- Basic Information Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5 class="mb-0 text-primary">
                <i class="fas fa-info-circle me-2"></i>Idea Details
            </h5>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="info-group">
                        <div class="info-item">
                            <span class="info-label">Category:</span>
                            <span class="info-value fw-semibold">{{ $voice->category->name }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Submitted by:</span>
                            <span class="info-value fw-semibold">{{ $voice->user->name }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Department:</span>
                            <span class="info-value">{{ $voice->user->departemen ?? 'N/A' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Division:</span>
                            <span class="info-value">{{ $voice->user->divisi ?? 'N/A' }}</span>
                        </div>
                        @if($voice->id_category !=3)
                        <div class="info-item">
                            <span class="info-label">Jenis:</span>
                            <span class="info-value">{{ $voice->jenis ?? 'N/A' }}</span>
                        </div>
                        @endif
                        @if($voice->id_category ===3)
                        <div class="info-item">
                            <span class="info-label">Line:</span>
                            <span class="info-value">{{ $voice->line ?? 'N/A' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Pos/Process:</span>
                            <span class="info-value">{{ $voice->pos ?? 'N/A' }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-group">
                        <div class="info-item">
                            <span class="info-label">Created:</span>
                            <span class="info-value">{{ $voice->formattedCreatedAt }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Planning Schedule:</span>
                            <span class="info-value">{{ $voice->schedule ? \Carbon\Carbon::parse($voice->schedule)->format('d M Y') : 'Not set' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Due Schedule:</span>
                            <span class="info-value">{{ $voice->donesch ? \Carbon\Carbon::parse($voice->donesch)->format('d M Y') : 'Not set' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">PIC:</span>
                            <span class="info-value">{{ $voice->pic ?? 'Not assigned' }}</span>
                        </div>
                        @if($voice->id_category === 3)
                        <div class="info-item">
                            <span class="info-label">Score:</span>
                            <span class="info-value">{{ $voice->score ?? 'Not assigned' }}</span>
                        </div>
                        @else
                        <div class="info-item">
                            <span class="info-label">Score:</span>
                            <span class="info-value">{{ $voice->score ?? 'Not assigned' }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Issue & Idea Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5 class="mb-0 text-primary">
                <i class="fas fa-lightbulb me-2"></i>Issue & Improvement Idea
            </h5>
        </div>
        <div class="card-body">
            <div class="content-section mb-4">
                <h6 class="content-label text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>Issue Description
                </h6>
                <div class="content-text">{{ $voice->issue }}</div>
            </div>
            <div class="content-section">
                <h6 class="content-label text-success">
                    <i class="fas fa-lightbulb me-2"></i>Improvement Idea
                </h6>
                <div class="content-text">{{ $voice->idea }}</div>
            </div>
        </div>
    </div>

    <!-- Attachment Card (Before & After Images) -->
    <div class="card shadow-sm mb-4">
        <div class="card-header text-center">
            <h5 class="mb-0 text-primary">
                <i class="fas fa-images me-2"></i>Before & After Documentation
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="row g-0">
                <div class="col-md-6 border-end">
                    <div class="image-section p-4 text-center">
                        <h6 class="image-label text-danger mb-3">
                            <i class="fas fa-arrow-left me-2"></i>Before
                        </h6>
                        <div class="image-container">
                            @if($voice->gambar)
                                <img src="{{ asset('storage/' . $voice->gambar) }}"
                                     class="img-fluid rounded shadow-sm"
                                     alt="Before Image"
                                     style="max-height: 300px; max-width: 100%; object-fit: contain;">
                            @else
                                <img src="{{ asset('assets/img/No_Image_Available.jpg') }}"
                                     class="img-fluid rounded shadow-sm opacity-50"
                                     alt="No Image Available"
                                     style="max-height: 300px; max-width: 100%; object-fit: contain;">
                                <p class="text-muted mt-2">No image available</p>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="image-section p-4 text-center">
                        <h6 class="image-label text-success mb-3">
                            <i class="fas fa-arrow-right me-2"></i>After
                        </h6>
                        <div class="image-container">
                            @if($voice->gambarAfter)
                                <img src="{{ asset('storage/' . $voice->gambarAfter) }}"
                                     class="img-fluid rounded shadow-sm"
                                     alt="After Image"
                                     style="max-height: 300px; max-width: 100%; object-fit: contain;">
                            @else
                                <img src="{{ asset('assets/img/No_Image_Available.jpg') }}"
                                     class="img-fluid rounded shadow-sm opacity-50"
                                     alt="No Image Available"
                                     style="max-height: 300px; max-width: 100%; object-fit: contain;">
                                <p class="text-muted mt-2">No image available</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if(Auth::user()->isAdmin() || Auth::user()->isSuperAdmin())
    @if($voice->category->id === 3)
    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5 class="mb-0 text-success">
                <i class="fas fa-star me-2"></i>Score input
            </h5>
        </div>
        <div class="card-body">
            <div class="content-section">
                <div class="content-box bg-light rounded shadow-sm p-3">
                    <form method="POST" action="{{ route('voices.updateScore', $voice->id) }}">
                        @csrf
                        <div class="d-flex align-items-center gap-2">
                            <input type="number" name="score" value="{{ $voice->score }}" class="form-control form-control-sm w-100" min="0" max="100">
                            <button type="submit" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-save me-1"></i>Save Score
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5 class="mb-0 text-primary">
                <i class="fas fa-lightbulb me-2"></i>Reward input
            </h5>
        </div>
        <div class="card-body">
            <div class="content-section">
                <div class="content-box bg-light rounded shadow-sm p-3">
                    <form method="POST" action="{{ route('voices.updateReward', $voice->id) }}">
                        @csrf
                        <div class="d-flex align-items-center gap-2">
                            <input type="number" name="reward" value="{{ $voice->reward }}" class="form-control form-control-sm w-100">
                            <button type="submit" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-save me-1"></i>Save Reward
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
    @endif

    @if(Auth::user()->isAdmin() || Auth::user()->isSuperAdmin() || $voice->response)
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0 text-info">
                    <i class="fas fa-tasks me-2"></i>Response
                </h5>
            </div>
            <div class="card-body">
                <div class="content-section">
                    <div class="content-box bg-light rounded shadow-sm p-3">
                        <form method="POST" action="{{ route('voices.updateResponse', $voice->id) }}">
                            @csrf
                            <div class="d-flex flex-column gap-2">
                                <textarea name="response" class="form-control form-control-sm w-100" rows="3" placeholder="Enter your response here..."
                                @if(!Auth::user()->isSuperAdmin() && !Auth::user()->isAdmin())
                                disabled
                                @endif
                                >{{ $voice->response }}</textarea>
                                @if(Auth::user()->isSuperAdmin()||Auth::user()->isAdmin())
                                <button type="submit" class="btn btn-outline-success btn-sm align-right">
                                    <i class="fa-solid fa-reply me-1"></i> Save Response
                                </button>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<div class="modal-footer border-top">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
        <i class="fas fa-times me-2"></i>Close
    </button>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof initProgressCircle === 'function') {
            initProgressCircle({{ $voice->progress * 25 }});
        }

        document.querySelectorAll('.progress-update').forEach(item => {
            item.addEventListener('click', updateVoiceProgress);
        });

        const voiceId = {{ $voice->id }};
        const categoryId = {{ $voice->id_category }};
        const csrfToken = '{{ csrf_token() }}';

        if (categoryId === 3) {
            const saveScoreBtn = document.getElementById('saveScoreBtn');
            const scoreInput = document.getElementById('scoreInput');

            if (saveScoreBtn && scoreInput) {
                saveScoreBtn.addEventListener('click', function () {
                    const score = scoreInput.value;

                    fetch(`/voices/${voiceId}/update-score`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ score: score })
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Failed to save score');
                        return response.json();
                    })
                    .then(data => {
                        alert('Score saved successfully!');
                    })
                    .catch(error => {
                        alert('Error saving score: ' + error.message);
                        console.error(error);
                    });
                });
            }

        } else {
            const saveRewardBtn = document.getElementById('saveRewardBtn');
            const rewardInput = document.getElementById('rewardInput');

            if (saveRewardBtn && rewardInput) {
                saveRewardBtn.addEventListener('click', function () {
                    const reward = rewardInput.value;

                    fetch(`/voices/${voiceId}/update-reward`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ reward: reward })
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Failed to save reward');
                        return response.json();
                    })
                    .then(data => {
                        alert('Reward saved successfully!');
                    })
                    .catch(error => {
                        alert('Error saving reward: ' + error.message);
                        console.error(error);
                    });
                });
            }
        }
    });
</script>
