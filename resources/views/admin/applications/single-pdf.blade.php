<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application - {{ $application->student->name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
            padding: 40px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #4f46e5;
            padding-bottom: 20px;
        }

        .header h1 {
            color: #1f2937;
            font-size: 28px;
            margin-bottom: 5px;
        }

        .header p {
            color: #6b7280;
            font-size: 14px;
        }

        .section {
            background-color: #f9fafb;
            padding: 20px;
            border-left: 4px solid #4f46e5;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .section-title {
            color: #4f46e5;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .info-item {
            margin-bottom: 10px;
        }

        .info-label {
            font-weight: bold;
            color: #6b7280;
            font-size: 13px;
            display: block;
            margin-bottom: 3px;
        }

        .info-value {
            color: #1f2937;
            font-size: 14px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Job Application</h1>
        <p>{{ $application->student->name }}</p>
        <p style="font-size: 12px; margin-top: 5px;">Applied on {{ $application->created_at->format('F d, Y') }}</p>
    </div>

    <!-- Job Information -->
    <div class="section">
        <div class="section-title">Job Information</div>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Job Title</span>
                <span class="info-value">{{ $application->companyJob->job_title }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Company</span>
                <span class="info-value">{{ $application->companyJob->company_name }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Location</span>
                <span class="info-value">{{ $application->companyJob->location }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Job Type</span>
                <span class="info-value">{{ $application->companyJob->jobType->name }}</span>
            </div>
        </div>
    </div>

    <!-- Personal Information -->
    <div class="section">
        <div class="section-title">Personal Information</div>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Full Name</span>
                <span class="info-value">{{ $application->student->name }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $application->student->email }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Phone</span>
                <span class="info-value">{{ $application->student->phone ?? 'Not provided' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Gender</span>
                <span class="info-value">{{ ucfirst($application->student->gender ?? 'N/A') }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Date of Birth</span>
                <span
                    class="info-value">{{ $application->student->dob ? $application->student->dob->format('M d, Y') : 'Not provided' }}</span>
            </div>
            <div class="info-item full-width">
                <span class="info-label">Address</span>
                <span class="info-value">
                    {{ $application->student->address ? $application->student->address . ', ' : '' }}
                    {{ $application->student->city }}, {{ $application->student->state }},
                    {{ $application->student->country }}
                </span>
            </div>
        </div>
    </div>

    <!-- Professional Information -->
    <div class="section">
        <div class="section-title">Professional Information</div>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Education</span>
                <span class="info-value">{{ $application->student->education->degree ?? 'Not specified' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Experience</span>
                <span class="info-value">{{ $application->student->experience_years ?? 0 }} years</span>
            </div>
            <div class="info-item">
                <span class="info-label">Preferred Category</span>
                <span class="info-value">{{ $application->student->jobCategory->name ?? 'Not specified' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Resume</span>
                <span class="info-value">{{ $application->student->resume ? 'Attached' : 'Not uploaded' }}</span>
            </div>
            @if (!empty($application->student->skills))
                <div class="info-item full-width">
                    <span class="info-label">Skills</span>
                    <span class="info-value">
                        {{ is_array($application->student->skills)
                            ? implode(', ', $application->student->skills)
                            : $application->student->skills }}
                    </span>
                </div>
            @endif
        </div>
    </div>

    <div class="footer">
        <p>This is a computer-generated document. No signature is required.</p>
        <p>&copy; {{ now()->year }} Placement Portal. All rights reserved.</p>
    </div>
</body>

</html>
