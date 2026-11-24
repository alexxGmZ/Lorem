<div class="bg-light">
    <h1>Dashboard</h1>

    <div class="row g-3 p-3">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="p-3 h-100 bg-secondary bg-opacity-10 border border-0 shadow rounded rounded-4">
                <p class="fs-3 fw-bold mb-0">
                    <i style="font-size: 3rem;" class="bi bi-calendar3 text-secondary me-2"></i>
                    21 Reservations
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="p-3 h-100 bg-primary bg-opacity-10 border border-0 shadow rounded rounded-4">
                <p class="fs-3 fw-bold mb-0">
                    <i style="font-size: 3rem;" class="bi bi-person-fill-check text-primary me-2"></i>
                    {{ $userCount }} Users
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="p-3 h-100 bg-danger bg-opacity-10 border border-0 shadow rounded rounded-4">
                <p class="fs-3 fw-bold mb-0">
                    <i style="font-size: 3rem;" class="bi bi-person-fill-slash text-danger me-2"></i>
                    0 Blocked
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="p-3 h-100 bg-success bg-opacity-10 border border-0 shadow rounded rounded-4">
                <p class="fs-3 fw-bold mb-0">
                    <i style="font-size: 3rem;" class="bi bi-person-fill-gear text-success me-2"></i>
                    {{ $staffCount }} Staff
                </p>
            </div>
        </div>
    </div>
</div>
