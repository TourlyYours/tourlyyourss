import './bootstrap';

import Alpine from 'alpinejs';
import ApexCharts from 'apexcharts';

window.Alpine = Alpine;

Alpine.start();

const initDashboardCharts = () => {
    const growthEl = document.getElementById('chart-user-growth');
    const destinationEl = document.getElementById('chart-destination-submissions');
    const agencyReferralEl = document.getElementById('chart-agency-monthly-referrals');

    if (growthEl && !growthEl.dataset.chartInitialized) {
        const categories = JSON.parse(growthEl.dataset.categories || '[]');
        const seriesData = JSON.parse(growthEl.dataset.series || '[]');

        const growthChart = new ApexCharts(growthEl, {
            chart: {
                type: 'line',
                height: 290,
                toolbar: { show: false },
                animations: { easing: 'easeinout', speed: 500 },
                fontFamily: 'Inter, Segoe UI, sans-serif',
            },
            series: [{ name: 'Users', data: seriesData }],
            colors: ['#2452C8'],
            stroke: { curve: 'straight', width: 3 },
            markers: {
                size: 3,
                strokeWidth: 0,
                colors: ['#2452C8'],
                hover: { size: 5 },
            },
            grid: {
                borderColor: '#e6edf7',
                strokeDashArray: 0,
                xaxis: { lines: { show: false } },
                yaxis: { lines: { show: true } },
            },
            xaxis: {
                categories,
                axisBorder: { show: false },
                axisTicks: { show: false },
                labels: { style: { colors: '#6b7280', fontSize: '12px' } },
            },
            yaxis: {
                min: 0,
                forceNiceScale: true,
                labels: {
                    style: { colors: '#94a3b8', fontSize: '12px' },
                    formatter: (value) => Math.round(value).toLocaleString(),
                },
            },
            tooltip: {
                y: { formatter: (value) => `${Math.round(value).toLocaleString()} users` },
            },
            dataLabels: { enabled: false },
            legend: { show: false },
        });

        growthChart.render();
        growthEl.dataset.chartInitialized = 'true';
    }

    if (destinationEl && !destinationEl.dataset.chartInitialized) {
        const categories = JSON.parse(destinationEl.dataset.categories || '[]');
        const seriesData = JSON.parse(destinationEl.dataset.series || '[]');

        const destinationChart = new ApexCharts(destinationEl, {
            chart: {
                type: 'bar',
                height: 290,
                toolbar: { show: false },
                animations: { easing: 'easeinout', speed: 500 },
                fontFamily: 'Inter, Segoe UI, sans-serif',
            },
            series: [{ name: 'Submissions', data: seriesData }],
            colors: ['#0f996a'],
            plotOptions: {
                bar: {
                    borderRadius: 6,
                    borderRadiusApplication: 'end',
                    columnWidth: '76%',
                },
            },
            grid: {
                borderColor: '#e6edf7',
                strokeDashArray: 0,
                xaxis: { lines: { show: false } },
                yaxis: { lines: { show: true } },
            },
            xaxis: {
                categories,
                axisBorder: { show: false },
                axisTicks: { show: false },
                labels: { style: { colors: '#6b7280', fontSize: '12px' } },
            },
            yaxis: {
                min: 0,
                forceNiceScale: true,
                labels: {
                    style: { colors: '#94a3b8', fontSize: '12px' },
                    formatter: (value) => Math.round(value).toLocaleString(),
                },
            },
            tooltip: {
                y: { formatter: (value) => `${Math.round(value).toLocaleString()} submissions` },
            },
            dataLabels: { enabled: false },
            legend: { show: false },
        });

        destinationChart.render();
        destinationEl.dataset.chartInitialized = 'true';
    }

    if (agencyReferralEl && !agencyReferralEl.dataset.chartInitialized) {
        const categories = JSON.parse(agencyReferralEl.dataset.categories || '[]');
        const seriesData = JSON.parse(agencyReferralEl.dataset.series || '[]');
        const maxValue = Math.max(...seriesData, 0);
        const yAxisMax = Math.max(28, Math.ceil(maxValue / 7) * 7);

        const agencyReferralChart = new ApexCharts(agencyReferralEl, {
            chart: {
                type: 'bar',
                height: 340,
                toolbar: { show: false },
                animations: { easing: 'easeinout', speed: 500 },
                fontFamily: 'Inter, Segoe UI, sans-serif',
            },
            series: [{ name: 'Referrals', data: seriesData }],
            colors: ['#2f44db'],
            plotOptions: {
                bar: {
                    borderRadius: 6,
                    borderRadiusApplication: 'end',
                    columnWidth: '80%',
                },
            },
            grid: {
                borderColor: '#e2e8f0',
                strokeDashArray: 3,
                xaxis: { lines: { show: false } },
                yaxis: { lines: { show: true } },
            },
            xaxis: {
                categories,
                axisBorder: { color: '#94a3b8' },
                axisTicks: { show: false },
                labels: { style: { colors: '#64748b', fontSize: '12px' } },
            },
            yaxis: {
                min: 0,
                max: yAxisMax,
                tickAmount: 4,
                labels: {
                    style: { colors: '#94a3b8', fontSize: '12px' },
                    formatter: (value) => Math.round(value).toLocaleString(),
                },
            },
            tooltip: {
                y: { formatter: (value) => `${Math.round(value).toLocaleString()} referrals` },
            },
            dataLabels: { enabled: false },
            legend: { show: false },
        });

        agencyReferralChart.render();
        agencyReferralEl.dataset.chartInitialized = 'true';
    }
};

initDashboardCharts();
