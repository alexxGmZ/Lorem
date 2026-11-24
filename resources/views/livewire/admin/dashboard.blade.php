<div class="bg-light">
    <h1>Dashboard</h1>

    <div class="row p-3">
        <div class="col m-2 p-3 bg-secondary bg-opacity-10 border border-0 shadow rounded rounded-4">
            <p class="fs-3 fw-bold mb-0">
                <i style="font-size: 3rem;" class="bi bi-calendar3 text-secondary me-2"></i>
                21 Reservations
            </p>
        </div>
        <div class="col m-2 p-3 bg-primary bg-opacity-10 border border-0 shadow rounded rounded-4">
            <p class="fs-3 fw-bold mb-0">
                <i style="font-size: 3rem;" class="bi bi-person-fill-check text-primary me-2"></i>
                {{ $userCount }} Users
            </p>
        </div>
        <div class="col m-2 p-3 bg-danger bg-opacity-10 border border-0 shadow rounded rounded-4">
            <p class="fs-3 fw-bold mb-0">
                <i style="font-size: 3rem;" class="bi bi-person-fill-slash text-danger me-2"></i>
                0 Blocked
            </p>
        </div>
        <div class="col m-2 p-3 bg-success bg-opacity-10 border border-0 shadow rounded rounded-4">
            <p class="fs-3 fw-bold mb-0">
                <i style="font-size: 3rem;" class="bi bi-person-fill-gear text-success me-2"></i>
                {{ $staffCount }} Staff
            </p>
        </div>
    </div>
</div>
