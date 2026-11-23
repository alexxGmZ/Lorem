<div class="bg-light">
    <h1>Dashboard</h1>

    <div class="row p-3">
        <div class="col m-2 p-3 bg-white border border-0 shadow rounded rounded-4">
            <p class="fs-3 fw-bold">
                <i class="bi bi-person-fill-check text-primary"></i>
                {{ $userCount }} Users
            </p>
        </div>
        <div class="col m-2 p-3 bg-white border border-0 shadow rounded rounded-4">
            <p class="fs-3 fw-bold">
                <i class="bi bi-person-fill-slash text-danger"></i>
                0 Blocked
            </p>
        </div>
        <div class="col m-2 p-3 bg-white border border-0 shadow rounded rounded-4">
            <p class="fs-3 fw-bold">
                <i class="bi bi-person-fill-gear text-success"></i>
                {{ $staffCount }} Staff
            </p>
        </div>
    </div>
</div>
