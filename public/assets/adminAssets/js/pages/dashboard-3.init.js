function hexToRGB(a, e) {
    var r = parseInt(a.slice(1, 3), 16),
        t = parseInt(a.slice(3, 5), 16),
        o = parseInt(a.slice(5, 7), 16);
    return e
        ? "rgba(" + r + ", " + t + ", " + o + ", " + e + ")"
        : "rgb(" + r + ", " + t + ", " + o + ")";
}

!(function (i) {
    "use strict";
    function a() {
        (this.$body = i("body")), (this.charts = []);
    }

    a.prototype.respChart = function (e, r, t, o) {
        var s = e.get(0).getContext("2d");
        Chart.defaults.global.defaultFontColor = "#8391a2";
        Chart.defaults.scale.gridLines.color = "#8391a2";
        var n = i(e).parent();
        return (function () {
            var a;
            switch ((e.attr("width", i(n).width()), r)) {
                case "Bar":
                    a = new Chart(s, { type: "bar", data: t, options: o });
                    break;
            }
            return a;
        })();
    };

    a.prototype.initCharts = function () {
        var e = this;
        var s = ["#1fa083", "#f1556c", "#4a81d4", "#e3eaef"];

        fetch("/dashboardChart")
            .then(response => response.json())
            .then(data => {
                var charts = [];

                // Project Vs Activity Chart
                if (i("#project-main-activity-chart").length) {
                    var chartData1 = {
                        labels: data.project_name,
                        datasets: [
                            {
                                label: "Total Main Activities",
                                backgroundColor: hexToRGB(s[0], 0.3),
                                borderColor: s[0],
                                data: data.total_activity,
                                fill: false,
                            }
                        ],
                    };
                    charts.push(
                        e.respChart(i("#project-main-activity-chart"), "Bar", chartData1, {
                            maintainAspectRatio: !1,
                            legend: { display: !1 },
                            tooltips: { intersect: !1 },
                            scales: {
                                xAxes: [{ gridLines: { color: "rgba(0,0,0,0.05)" } }],
                                yAxes: [{ ticks: { beginAtZero: true, stepSize: 10 }, gridLines: { color: "rgba(0,0,0,0)" } }],
                            },
                        })
                    );
                }

                // Project Vs Sub Activity Chart
                if (i("#main-activty-sub-chart").length) {
                    var chartData2 = {
                        labels: data.activity_name,
                        datasets: [
                            {
                                label: "Total Sub Activities",
                                backgroundColor: hexToRGB(s[2], 0.3),
                                borderColor: s[2],
                                data: data.total_sub,
                                fill: false,
                            }
                        ],
                    };
                    charts.push(
                        e.respChart(i("#main-activty-sub-chart"), "Bar", chartData2, {
                            maintainAspectRatio: !1,
                            legend: { display: !1 },
                            tooltips: { intersect: !1 },
                            scales: {
                                xAxes: [{ gridLines: { color: "rgba(0,0,0,0.05)" } }],
                                yAxes: [{ ticks: { beginAtZero: true, stepSize: 10 }, gridLines: { color: "rgba(0,0,0,0)" } }],
                            },
                        })
                    );
                }

                e.charts = charts;
            })
            .catch(error => console.error("Error fetching chart data:", error));
    };

    a.prototype.init = function () {
        var e = this;
        Chart.defaults.global.defaultFontFamily = "Nunito,sans-serif";
        e.initCharts();
        i(window).on("resize", function () {
            i.each(e.charts, function (a, e) {
                try {
                    e.destroy();
                } catch (a) {}
            });
            e.initCharts();
        });
    };

    i.ChartJs = new a();
    i.ChartJs.Constructor = a;
})(window.jQuery),
    (function () {
        "use strict";
        window.jQuery.ChartJs.init();
    })();
