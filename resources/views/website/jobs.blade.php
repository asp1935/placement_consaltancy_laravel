@extends('website.app')

@section('content')
    <div class="container py-5">
        <h2 class="text-primary text-center mb-5">Job Openings</h2>

        <div class="filter-section">
            <form method="GET" action="{{ route('jobs') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">

                <div class="row g-3 justify-content-center">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Location</label>
                        <select name="experience" class="form-select">
                            <option value="">All Levels</option>
                            <option value="fresher" {{ request('experience') == 'fresher' ? 'selected' : '' }}>Fresher (0
                                yrs)
                            </option>
                            <option value="junior" {{ request('experience') == 'junior' ? 'selected' : '' }}>Junior (1-3
                                yrs)
                            </option>
                            <option value="mid" {{ request('experience') == 'mid' ? 'selected' : '' }}>Mid-Level (3-5
                                yrs)
                            </option>
                            <option value="senior" {{ request('experience') == 'senior' ? 'selected' : '' }}>Senior (5+ yrs)
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Job Type</label>
                        <select name="job_type" class="form-select">
                            <option value="">All Types</option>
                            @foreach ($jobTypes as $type)
                                <option value="{{ $type->id }}"
                                    {{ request('job_type') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Category</label>
                        <select name="category" class="form-select">
                            <option value="">All Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Search</label>
                        <input name="search" id="searchFilter" type="text" class="form-control"
                            placeholder="Job title, company...">
                    </div>

                    <div class="col-12 text-center mt-3">
                        <button type="submit" class="btn btn-luxury px-5 fw-semibold" onclick="applyFilters()">Apply
                            Filters</button>
                    </div>
                </div>
            </form>

        </div>

        <div id="jobsGrid" class="row g-4">
            @if ($jobs->count() > 0)
                @foreach ($jobs as $job)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 border-0 shadow-lg rounded-3 overflow-hidden">

                            <!-- Card Header -->
                            <div class="px-4 py-3 text-white" style="background: var(--gradient);">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 class="mb-1 fw-bold">{{ $job->job_title }}</h5>
                                        <small class="text-light">{{ $job->company_name }}</small>
                                    </div>

                                    <!-- Posted Time / New Badge -->
                                    <div class="text-end">
                                        @php
                                            $postedTime = $job->created_at->diffForHumans();
                                            $isNew = $job->created_at->diffInDays(now()) <= 1;
                                        @endphp

                                        @if ($isNew)
                                            <span class="badge bg-danger text-white fw-bold mb-1">
                                                <i class="fas fa-bolt me-1"></i>NEW
                                            </span><br>
                                        @endif
                                        <small class="text-light">Posted {{ $postedTime }}</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <p class="mb-2 text-muted small">
                                        <i class="fas fa-map-marker-alt text-primary me-2"></i>{{ $job->location }}
                                    </p>
                                    <p class="mb-2 text-muted small">
                                        <i class="fas fa-clock text-primary me-2"></i>{{ $job->jobType->name ?? 'N/A' }}
                                    </p>
                                    <p class="mb-2 text-muted small">
                                        <i
                                            class="fas fa-user-tie text-primary me-2"></i>{{ $job->min_exp }}–{{ $job->max_exp }}
                                        years
                                    </p>
                                    {{-- <p class="mb-2 text-muted small">
                                        <i class="fas fa-building text-primary me-2"></i>{{ $job->department ?? '—' }}
                                    </p> --}}
                                    <p class="mb-2 text-muted small">
                                        <i class="fas fa-tag text-primary me-2"></i>{{ $job->jobCategory->name ?? '—' }}
                                    </p>

                                    <!-- Openings -->
                                    {{-- @php $openings = $job->openings ?? 0; @endphp
                                    @if ($openings > 0)
                                        <div class="d-flex align-items-center bg-light border rounded-3 p-2 mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <span class="text-success small fw-semibold">
                                                <strong>{{ $openings }}</strong> opening(s) available
                                            </span>
                                        </div>
                                    @endif --}}

                                    <!-- Description -->
                                    <p class="text-secondary small"
                                        style="max-height: 60px; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $job->description }}
                                    </p>

                                    <!-- Badges -->
                                    <div class="d-flex flex-wrap gap-2 mt-2">
                                        <span class="badge rounded-pill bg-light text-primary border border-primary">
                                            {{ $job->jobType->name ?? 'N/A' }}
                                        </span>
                                        @if ($job->subJobCategory)
                                            <span class="badge rounded-pill bg-light text-info border border-info">
                                                {{ $job->subJobCategory->name }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div class="d-flex gap-2 mt-3">
                                    <button class="btn btn-outline-primary flex-fill"
                                        onclick='openJobViewModal(@json($job))'>
                                        <i class="fas fa-eye me-1"></i> View
                                    </button>



                                    <a href="{{ route('student.login') }}" class="btn flex-fill text-white"
                                        style="background: var(--gradient)">
                                        <i class="fas fa-paper-plane me-1"></i> Apply
                                    </a>

                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="text-center text-muted py-5">
                    <i class="fas fa-search fa-3x mb-3"></i>
                    <h4>No jobs found matching your criteria.</h4>
                </div>
            @endif

        </div>
        <!-- Job View Modal -->
        <div class="modal fade" id="jobViewModal" tabindex="-1" aria-labelledby="jobViewModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg">

                    <!-- Modal Header -->
                    <div class="modal-header text-white" style="background: var(--gradient);">
                        <div>
                            <h5 class="modal-title fw-bold mb-1" id="viewJobTitle"></h5>
                            <small id="viewCompanyName" class="text-light"></small>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <!-- Modal Body -->
                    <div class="modal-body p-4">

                        <!-- Job Info Grid -->
                        <div class="row g-3 mb-4 bg-light p-3 rounded">
                            <div class="col-6 col-md-3">
                                <p class="text-uppercase text-muted small mb-1 fw-semibold">Location</p>
                                <p class="fw-bold text-dark mb-0" id="viewLocation"></p>
                            </div>
                            <div class="col-6 col-md-3">
                                <p class="text-uppercase text-muted small mb-1 fw-semibold">Job Type</p>
                                <p class="fw-bold text-dark mb-0" id="viewJobType"></p>
                            </div>
                            <div class="col-6 col-md-3">
                                <p class="text-uppercase text-muted small mb-1 fw-semibold">Experience</p>
                                <p class="fw-bold text-dark mb-0" id="viewExperience"></p>
                            </div>
                            <div class="col-6 col-md-3">
                                <p class="text-uppercase text-muted small mb-1 fw-semibold">Category</p>
                                <p class="fw-bold text-dark mb-0" id="viewCategory"></p>
                            </div>
                        </div>

                        <!-- Posted Info -->
                        <div class="alert alert-primary py-2 mb-4 d-flex align-items-center">
                            <i class="fas fa-calendar-alt me-2"></i>
                            <span id="viewPostedInfo"></span>
                        </div>

                        <!-- Openings -->
                        <div id="viewOpeningStatus" class="mb-4"></div>

                        <!-- Job Description -->
                        <div class="mb-4">
                            <h6 class="fw-bold text-dark mb-2">
                                <i class="fas fa-align-left text-primary me-2"></i> Job Description
                            </h6>
                            <div class="bg-light p-3 rounded text-muted small" id="viewDescription"></div>
                        </div>

                        <!-- Requirements -->
                        <div id="viewRequirementsSection" class="mb-4 d-none">
                            <h6 class="fw-bold text-dark mb-2">
                                <i class="fas fa-list-check text-primary me-2"></i> Requirements
                            </h6>
                            <div class="bg-light p-3 rounded text-muted small" id="viewRequirements"></div>
                        </div>

                        <!-- Key Info -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <h6 class="fw-bold text-dark mb-2">
                                    <i class="fas fa-graduation-cap text-primary me-2"></i> Education
                                </h6>
                                <div id="viewEducation" class="text-muted small"></div>
                            </div>

                            <div class="col-md-6">
                                <h6 class="fw-bold text-dark mb-2">
                                    <i class="fas fa-laptop-house text-primary me-2"></i> Working Mode
                                </h6>
                                <p class="text-muted small mb-0" id="viewWorkingMode"></p>
                            </div>
                        </div>

                        <!-- Company Info -->
                        <div class="bg-light border-start border-4 border-primary p-3 rounded">
                            <h6 class="fw-bold text-dark mb-2">
                                <i class="fas fa-building text-primary me-2"></i> Company Information
                            </h6>
                            <p class="text-muted small mb-0" id="viewCompanyInfo"></p>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer bg-light border-top">
                        {{-- <button id="viewApplyBtn" onclick="switchToApplyModal()"
                            class="btn btn-primary fw-semibold d-flex align-items-center justify-content-center">
                            <i class="fas fa-paper-plane me-2"></i> Apply Now
                        </button> --}}
                        <button type="button"
                            class="btn btn-secondary fw-semibold d-flex align-items-center justify-content-center"
                            data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i> Close
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </div>

@endsection

@section('scripts')
    <script>
        const jobsData = @json($jobs);

        function openJobViewModal(jobData) {

            // Open the Bootstrap modal
            const modal = new bootstrap.Modal(document.getElementById('jobViewModal'));
            modal.show();

            // Populate modal fields
            document.getElementById('viewJobTitle').textContent = jobData.job_title;
            document.getElementById('viewCompanyName').textContent = jobData.company_name;
            document.getElementById('viewLocation').textContent = jobData.location;
            document.getElementById('viewJobType').textContent = jobData.job_type?.name ?? 'N/A';
            document.getElementById('viewExperience').textContent = `${jobData.min_exp}-${jobData.max_exp} years`;
            document.getElementById('viewCategory').textContent = jobData.job_category?.name ?? 'N/A';

            // Posted info
            const postedDate = new Date(jobData.created_at).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
            document.getElementById('viewPostedInfo').textContent = `Posted on ${postedDate}`;

            // Openings
            const openingHTML = jobData.openings > 0 ?
                `<div class="alert alert-success py-2 mb-3">
                <i class="fas fa-check-circle me-2"></i>
                <strong>${jobData.openings}</strong> opening(s) available
               </div>` :
                '';
            document.getElementById('viewOpeningStatus').innerHTML = openingHTML;

            // Description
            document.getElementById('viewDescription').textContent = jobData.description ?? 'No description available.';

            // Requirements
            const reqSection = document.getElementById('viewRequirementsSection');
            if (jobData.requirements) {
                reqSection.classList.remove('d-none');
                document.getElementById('viewRequirements').textContent = jobData.requirements;
            } else {
                reqSection.classList.add('d-none');
            }

            // Education
            const educationHTML = jobData.educations?.length ?
                jobData.educations.map(e => `<p class="mb-1">• ${e.degree}</p>`).join('') :
                '<p class="fst-italic text-muted mb-0">Not specified</p>';
            document.getElementById('viewEducation').innerHTML = educationHTML;

            // Working mode
            document.getElementById('viewWorkingMode').textContent = jobData.working_mode?.name ?? 'Not specified';

            // Company info
            document.getElementById('viewCompanyInfo').textContent = `${jobData.company_name} | ${jobData.location}`;

            // Apply button
            // document.getElementById('viewApplyBtn').onclick = function() {
            //     openApplyModal(jobData.id, jobData.job_title);
            // };
        }
    </script>
@endsection
