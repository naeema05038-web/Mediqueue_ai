<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold m-0">Queue</h2>
    <button class="btn btn-success">Call next</button>
</div>
<p class="text-muted small">Highest urgency first, then arrival time. Live: refreshes every few seconds.</p>

<!-- ফিল্টার বার -->
<div class="row mb-3">
    <div class="col-md-6"><input type="text" class="form-control" placeholder="Search name or token"></div>
    <div class="col-md-3"><select class="form-select"><option>All statuses</option></select></div>
    <div class="col-md-3 d-flex">
        <select class="form-select me-2"><option>All services</option></select>
        <button class="btn btn-primary">Search</button>
    </div>
</div>

<!-- টেবিল -->
<div class="card p-0">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th class="ps-4">Token</th>
                <th>Patient</th>
                <th>Symptoms</th>
                <th>Service</th>
                <th>Urgency</th>
                <th>Wait</th>
                <th>Status</th>
                <th class="text-end pe-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- এখানে আপনার PHP foreach($queue) লুপটি বসবে -->
            <tr>
                <td class="ps-4 fw-bold">14</td>
                <td>Rahim A.</td>
                <td class="text-muted">Chest pain, dizzy</td>
                <td>Urgent Care</td>
                <td><span class="badge bg-danger rounded-pill">5</span></td>
                <td>Next</td>
                <td>Waiting</td>
                <td class="text-end pe-4">
                    <button class="btn btn-sm btn-outline-dark">Override</button>
                </td>
            </tr>
        </tbody>
    </table>
</div><div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold m-0">Queue</h2>
    <button class="btn btn-success">Call next</button>
</div>
<p class="text-muted small">Highest urgency first, then arrival time. Live: refreshes every few seconds.</p>

<!-- ফিল্টার বার -->
<div class="row mb-3">
    <div class="col-md-6"><input type="text" class="form-control" placeholder="Search name or token"></div>
    <div class="col-md-3"><select class="form-select"><option>All statuses</option></select></div>
    <div class="col-md-3 d-flex">
        <select class="form-select me-2"><option>All services</option></select>
        <button class="btn btn-primary">Search</button>
    </div>
</div>

<!-- টেবিল -->
<div class="card p-0">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th class="ps-4">Token</th>
                <th>Patient</th>
                <th>Symptoms</th>
                <th>Service</th>
                <th>Urgency</th>
                <th>Wait</th>
                <th>Status</th>
                <th class="text-end pe-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- এখানে আপনার PHP foreach($queue) লুপটি বসবে -->
            <tr>
                <td class="ps-4 fw-bold">14</td>
                <td>Rahim A.</td>
                <td class="text-muted">Chest pain, dizzy</td>
                <td>Urgent Care</td>
                <td><span class="badge bg-danger rounded-pill">5</span></td>
                <td>Next</td>
                <td>Waiting</td>
                <td class="text-end pe-4">
                    <button class="btn btn-sm btn-outline-dark">Override</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>