<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applications - {{ $job->job_title }}</title>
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
            font-size: 24px;
            margin-bottom: 10px;
        }

        .header p {
            color: #6b7280;
            font-size: 14px;
        }

        .job-info {
            background-color: #f9fafb;
            padding: 20px;
            border-left: 4px solid #4f46e5;
            margin-bottom: 30px;
        }

        .job-info h2 {
            color: #1f2937;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .job-info p {
            color: #6b7280;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .stats {
            display: flex;
            justify-content: space-around;
            margin-bottom: 30px;
        }

        .stat-box {
            text-align: center;
            padding: 15px;
            background: #e0e7ff;
            border-radius: 8px;
            flex: 1;
            margin: 0 10px;
        }

        .stat-box .number {
            font-size: 24px;
            font-weight: bold;
            color: #4f46e5;
        }

        .stat-box .label {
            font-size: 12px;
            color: #6b7280;
        }

        .application {
            page-break-inside: avoid;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .application-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e5e7eb;
        }

        .application-number {
            background: #4f46e5;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
        }

        .student-info {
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
            font-size: 12px;
            display: block;
            margin-bottom: 3px;
        }

        .info-value {
            color: #1f2937;
            font-size: 14px;
        }

        .section-title {
            font-weight: bold;
            color: #4f46e5;
            margin-top: 15px;
            margin-bottom: 10px;
            font-size: 14px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 5px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Job Applications Report</h1>
        <p>Generated on {{ now()->format('F d, Y h:i A') }}</p>
    </div>

    <div class="job-info">
        <h2>{{ $job->job_title }}</h2>
        <p><strong>Company:</strong> {{ $job->company_name }}</p>
        <p><strong>Location:</strong> {{ $job->location }}</p>
        <p><strong>Job Type:</strong> {{ $job->jobType->name }}</p>
        <p><strong>Experience Required:</strong> {{ $job->min_exp }}-{{ $job->max_exp }} years</p>
    </div>

    <div class="stats">
        <div class="stat-box">
            <div class="number">{{ $job->applications->count() }}</div>
            <div class="label">Total Applications</div>
        </div>
        <div class="stat-box">
            <div class="number">{{ $job->openings ?? 0 }}</div>
            <div class="label">Openings</div>
        </div>
        <div class="stat-box">
            <div class="number">{{ now()->format('M Y') }}</div>
            <div class="label">Report Month</div>
        </div>
    </div>

    @foreach ($job->applications as $index => $application)
        <div class="application">
            <div class="application-header">
                <div class="application-number">Application #{{ $index + 1 }}</div>
                <div style="color: #6b7280; font-size: 12px;">
                    Applied: {{ $application->created_at->format('M d, Y') }}
                </div>
            </div>

            <div class="student-info">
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

                <div class="info-item">
                    <span class="info-label">Education</span>
                    <span class="info-value">{{ $application->student->education->degree ?? 'Not specified' }}</span>
                </div>

                <div class="info-item">
                    <span class="info-label">Experience</span>
                    <span class="info-value">{{ $application->student->experience_years ?? 0 }} years</span>
                </div>

                <div class="info-item">
                    <span class="info-label">City</span>
                    <span class="info-value">{{ $application->student->city ?? 'Not provided' }}</span>
                </div>
            </div>

            @if ($application->student->address)
                <div class="section-title">Address</div>
                <p style="color: #4b5563; font-size: 13px;">{{ $application->student->address }},
                    {{ $application->student->city }}, {{ $application->student->state }},
                    {{ $application->student->country }}</p>
            @endif
            @if (!empty($application->student->skills))
                <div class="section-title">Skills</div>
                <p style="color: #4b5563; font-size: 13px;">
                    {{ is_array($application->student->skills)
                        ? implode(', ', $application->student->skills)
                        : $application->student->skills }}
                </p>
            @endif

        </div>
    @endforeach

    <div class="footer">
        <p>This is a computer-generated document. No signature is required.</p>
        <p>&copy; {{ now()->year }} Placement Portal. All rights reserved.</p>
    </div>
</body>

</html>
