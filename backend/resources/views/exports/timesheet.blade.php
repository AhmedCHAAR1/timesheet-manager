<table>
    {{-- Header Row --}}
    <tr>
        <td colspan="8" style="font-weight:bold; font-size:16px;">TIMESHEET</td>
    </tr>
    <tr>
        <td colspan="2">Name of person</td>
        <td colspan="6">{{ $project->person_name }}</td>
    </tr>
    <tr>
        <td colspan="2">Beneficiary</td>
        <td colspan="6">{{ $project->beneficiary }}</td>
    </tr>
    <tr>
        <td colspan="2">Name of the project</td>
        <td colspan="6">{{ $project->title }}</td>
    </tr>
    <tr>
        <td colspan="2">Grant agreement number</td>
        <td colspan="6">{{ $project->grant_number }}</td>
    </tr>
    <tr>
        <td colspan="2">Month</td>
        <td colspan="6">{{ $project->month }} {{ $project->year }}</td>
    </tr>

    {{-- Column Headers --}}
    <tr style="background-color:#d3d3d3; font-weight:bold;">
        <td>Date</td>
        <td>WP</td>
        <td colspan="6">Working Hours</td>
    </tr>

    {{-- Timesheet Data --}}
    @foreach ($project->timesheets as $entry)
        <tr>
            <td>{{ \Carbon\Carbon::parse($entry->work_date)->format('d/m/Y') }}</td>
            <td>{{ $entry->workPackage->code }}</td>
            <td colspan="6">{{ $entry->hours }}</td>
        </tr>
    @endforeach

    {{-- Footer --}}
    <tr>
        <td colspan="8"></td>
    </tr>
    <tr>
        <td colspan="4">Signature of the person</td>
        <td colspan="4">Signature of the supervisor</td>
    </tr>
</table>
