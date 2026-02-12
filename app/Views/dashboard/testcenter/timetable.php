<?= $this->extend('dashboard/baseLayout') ?>

<?= $this->section('content') ?>

<?= view('dashboard/testcenter/_headerSnippet') ?>

<div class="row mb-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3>Buchungsübersicht</h3>
            </div>
            <div class="card-body">
                <div id="calendar" class="w-100"></div>
            </div>
        </div>
    </div>
</div>

<script>



    document.addEventListener('DOMContentLoaded', function() {

        var calendarEl = document.getElementById('calendar');

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'timeGridWeek',
            eventMinHeight: <?= $center['data'][0]->booking_block; ?>,
        });

        calendar.render();
    });

</script>

<?= $this->endSection() ?>
