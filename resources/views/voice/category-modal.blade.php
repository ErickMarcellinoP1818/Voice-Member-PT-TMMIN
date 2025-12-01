<!-- Modal Header -->
<div class="modal-header">
    <h5 class="modal-title">
        <i class="fas fa-folder-open me-2"></i>
        {{ $category->name }}
        @if($status)
        <span class="badge bg-{{ $status == 'issue' ? 'issue' : ($status == 'followup' ? 'followup' : 'close') }} ms-2">
            {{ ucfirst($status) }}
        </span>
        @endif
        @if($selectedUser)
        <span class="badge bg-secondary ms-2">{{ $selectedUser->name }}</span>
        @endif
    </h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<!-- Modal Body -->
<div class="modal-body p-0">
    <div class="table-responsive">
        <table id="modalVoiceTable" class="table table-bordered table-striped table-hover text-nowrap align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama</th>
                    @if($category->id != 3)
                    <th>Jenis</th>
                    @endif
                    @if($category->id === 3)
                    <th>Line</th>
                    <th>Pos</th>
                    @endif
                    <th>Issue/Problem</th>
                    <th>Idea</th>
                    <th>Planning Schedule</th>
                    <th>Due Schedule</th>
                    <th>PIC</th>
                    <th>Progress</th>
                    @if($category->id === 3)
                    <th>Score</th>
                    @else
                    <th>Reward</th>
                    @endif
                    <th>
                        Response
                    </th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($voices as $index => $voice)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $voice->user->name}}</td>
                    @if($voice->id_category != 3)
                    <td>{{ $voice->jenis }}</td>
                    @endif
                    @if($voice->id_category === 3)
                    <td>{{ $voice->line }}</td>
                    <td>{{ $voice->pos }}</td>
                    @endif
                    <td>{{ $voice->issue }}</td>
                    <td>{{ $voice->idea }}</td>
                    <td>{{ $voice->formatted_schedule ?? '' }}</td>
                    <td>{{ $voice->formatted_donesch ?? '' }}</td>
                    <td>{{ $voice->pic }}</td>
                    <td>
                        <div class="progress-circle-container">
                            <div class="progress-circle-wrapper" data-voice-id="{{ $voice->id }}">
                                <svg width="60" height="60" viewBox="0 0 120 120" class="progress-circle">
                                    <!-- Background circle -->
                                    <circle cx="60" cy="60" r="58" fill="#f8f9fa" stroke="#e6e6e6" stroke-width="2" />

                                    <!-- Progress Quarters -->
                                    <!-- 1st Quarter (0-90 degrees) - Issue (25%) -->
                                    <path d="M60,60 L60,2 A58,58 0 0,1 118,60 Z"
                                        class="progress-quarter q1 {{ $voice->progress >= 1 ? 'active' : '' }}"
                                        data-quarter="1"
                                        fill="{{ $voice->progress >= 1 ? '#dc3545' : 'transparent' }}"
                                        stroke="#dee2e6"
                                        stroke-width="1" />

                                    <!-- 2nd Quarter (90-180 degrees) - Root Cause (50%) -->
                                    <path d="M60,60 L118,60 A58,58 0 0,1 60,118 Z"
                                        class="progress-quarter q2 {{ $voice->progress >= 2 ? 'active' : '' }}"
                                        data-quarter="2"
                                        fill="{{ $voice->progress >= 2 ? '#fd7e14' : 'transparent' }}"
                                        stroke="#dee2e6"
                                        stroke-width="1" />

                                    <!-- 3rd Quarter (180-270 degrees) - Follow-up (75%) -->
                                    <path d="M60,60 L60,118 A58,58 0 0,1 2,60 Z"
                                        class="progress-quarter q3 {{ $voice->progress >= 3 ? 'active' : '' }}"
                                        data-quarter="3"
                                        fill="{{ $voice->progress >= 3 ? '#ffc107' : 'transparent' }}"
                                        stroke="#dee2e6"
                                        stroke-width="1" />

                                    <!-- 4th Quarter (270-360 degrees) - Closed (100%) -->
                                    <path d="M60,60 L2,60 A58,58 0 0,1 60,2 Z"
                                        class="progress-quarter q4 {{ $voice->progress == 4 ? 'active' : '' }}"
                                        data-quarter="4"
                                        fill="{{ $voice->progress == 4 ? '#28a745' : 'transparent' }}"
                                        stroke="#dee2e6"
                                        stroke-width="1" />

                                    <!-- Center dot -->
                                    <circle cx="60" cy="60" r="4" fill="#495057" />
                                </svg>
                                <div class="progress-text">
                                    @if($voice->progress == 1)
                                    <span class="badge bg-issue">Issue</span>
                                    @elseif($voice->progress == 2)
                                    <span class="badge bg-issue">Root Cause Found</span>
                                    @elseif($voice->progress == 3)
                                    <span class="badge bg-followup">In Progress</span>
                                    @elseif($voice->progress == 4)
                                    <span class="badge bg-close">Closed</span>
                                    @endif
                                </div>
                                <div class="loading-overlay">
                                    <i class="fas fa-spinner fa-spin"></i>
                                </div>
                                <input type="hidden" class="current-progress" value="{{ $voice->progress }}">
                            </div>
                        </div>
                    </td>
                    @if($category->id === 3)
                    <td>{{ $voice->score }}</td>
                    @else
                    <td>{{ $voice->reward }}</td>
                    @endif
                    <td>
                        @if($voice->response)
                        Confirmed
                        @else
                        Waiting for response
                        @endif
                    </td>
                    <td>
                        <!-- Updated View Details Button - Now using data attributes for Modal JS -->
                        <button type="button" class="btn btn-info btn-sm" data-bs-dismiss="modal" aria-label="Close"
                            onclick="showVoiceDetails({{ $voice->id }})">
                            <i class="fas fa-eye"></i>
                        </button>

                        <!-- Edit button - always shown but conditionally disabled -->
                        <a href="{{ route('voice.edit', $voice->id) }}"
                            class="btn btn-primary edit-voice-btn {{ Auth::id() !== $voice->id_user ? 'disabled-link' : '' }}"
                            data-voice-user-id="{{ $voice->id_user }}"
                            title="{{ Auth::id() !== $voice->id_user ? 'You can only edit your own records' : 'Edit this record' }}">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('voice.destroy', $voice->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="btn btn-danger delete-voice-btn"
                                data-voice-user-id="{{ $voice->id_user }}"
                                {{ (!Auth::user()->isSuperAdmin() && Auth::id() !== $voice->id_user) ? 'disabled' : '' }}
                                title="{{ (!Auth::user()->isSuperAdmin() && Auth::id() !== $voice->id_user) ? 'You need super admin rights to delete other users\' records' : 'Delete this record' }}"
                                onclick="return confirm('Are you sure you want to delete this voice record?');">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="12" class="text-center py-4">
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>No voice records found for this category
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Footer -->
<div class="modal-footer">
    <a href="{{ route('voice.create') }}" class="btn btn-primary">
        <i class="fas fa-plus-circle me-1"></i> New Voice
    </a>
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
        <i class="fas fa-times me-1"></i> Close
    </button>
</div>

<!-- Load Modal CSS -->
<link href="{{ asset('css/details.css') }}" rel="stylesheet">

<style>
    /* Essential styles for progress circles */
    .progress-circle-container {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .progress-circle-wrapper {
        position: relative;
        display: inline-block;
        margin-bottom: 25px;
    }

    .progress-text {
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        text-align: center;
        width: 100%;
        margin-top: 5px;
    }

    .progress-quarter {
        cursor: pointer;
        transition: all 0.2s ease-in-out;
    }

    .progress-quarter:hover {
        filter: brightness(1.1);
        transform-origin: center;
        transform: scale(1.02);
    }

    .progress-quarter.active {
        stroke: #343a40;
        stroke-width: 1.5;
    }

    .loading-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(255, 255, 255, 0.7);
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        visibility: hidden;
    }

    .disabled-link {
        opacity: 0.65;
        cursor: not-allowed;
        pointer-events: none;
    }
</style>
