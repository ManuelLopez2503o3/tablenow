<script>
        $(function() {
            //-------------
            //- PIE CHART -
            //-------------
            var pieData = {
                labels: <?php echo $labels; ?>,
                datasets: [{
                    data: <?php echo $values; ?>,
                    backgroundColor: ['#f56954', '#00a65a'],
                }]
            };

            var pieOptions = {
                maintainAspectRatio: false,
                responsive: true,
            };

            new Chart($('#pieChart').get(0).getContext('2d'), {
                type: 'pie',
                data: pieData,
                options: pieOptions
            });

            //-------------
            //- BAR CHART -
            //-------------
            var barChartCanvas = $('#barChart').get(0).getContext('2d');
            var barData = {
                labels: <?php echo json_encode($dias); ?>,
                datasets: [{
                    label: 'Reservaciones por día',
                    backgroundColor: '#007bff',
                    borderColor: '#007bff',
                    borderWidth: 1,
                    data: <?php echo json_encode($totalReservaciones); ?>
                }]
            };
            var barOptions = {
                maintainAspectRatio: false,
                responsive: true,
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                }
            };

            var barChart = new Chart(barChartCanvas, {
                type: 'bar',
                data: barData,
                options: barOptions
            });

            //-------------
            //- LINE CHART -
            //-------------
            var lineData = {
                labels: <?php echo json_encode($horas); ?>,
                datasets: [{
                    label: 'Reservaciones por Hora',
                    fill: false,
                    borderColor: 'rgba(255,99,132,1)',
                    data: <?php echo json_encode($totalReservacionesPorHora); ?>
                }]
            };

            var lineOptions = {
                responsive: true,
                maintainAspectRatio: false
            };

            new Chart($('#lineChart').get(0).getContext('2d'), {
                type: 'line',
                data: lineData,
                options: lineOptions
            });
        });
        $(function() {
            //-------------
            //- PIE CHART CONTACTOS -
            //-------------
            <?php
            // Obtener los datos para la gráfica de contactos
            $contactos = $model->obtenerDatosContactosPorTipo();
            $contactoTipos = array_column($contactos, 'tipo_contacto');
            $totalContactos = array_column($contactos, 'total_contactos');
            ?>

            var contactPieData = {
                labels: <?php echo json_encode($contactoTipos); ?>,
                datasets: [{
                    data: <?php echo json_encode($totalContactos); ?>,
                    backgroundColor: function() {
                        var colors = {
                            'felicitacion': '#F3C300', // Amarillo menos chillón
                            'sugerencia': '#007bff', // Azul claro
                            'queja': '#FF4500', // Rojo más fuerte
                            'otro': '#800080' // Morado
                        };
                        var types = <?php echo json_encode($contactoTipos); ?>;
                        return types.map(function(type) {
                            return colors[type] || '#CCCCCC'; // Color por defecto si no se encuentra el tipo
                        });
                    }()
                }]
            };

            var contactPieOptions = {
                maintainAspectRatio: false,
                responsive: true,
            };

            new Chart($('#contactPieChart').get(0).getContext('2d'), {
                type: 'pie',
                data: contactPieData,
                options: contactPieOptions
            });
        });
        $(function() {
            // Obtener los datos para la gráfica de compras por rango de precios
            <?php
            // Obtener los datos para la gráfica
            $comprasPorRango = $model->obtenerDatosComprasPorRangoDePrecios();
            $rangos = array_column($comprasPorRango, 'rango_precio');
            $totales = array_column($comprasPorRango, 'total_compras');
            ?>

            var barChartCanvas = $('#barChartCompras').get(0).getContext('2d');
            var barData = {
                labels: <?php echo json_encode($rangos); ?>,
                datasets: [{
                    label: 'Total Compras por Rango de Precios',
                    backgroundColor: '#fb5849', // Verde lima
                    borderColor: '#fb5849', // Verde lima
                    borderWidth: 1,
                    data: <?php echo json_encode($totales); ?>
                }]
            };
            var barOptions = {
                maintainAspectRatio: false,
                responsive: true,
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                }
            };

            var barChart = new Chart(barChartCanvas, {
                type: 'bar',
                data: barData,
                options: barOptions
            });
        });
        
        


    </script>

  
