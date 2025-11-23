      </div>
    </section>
  </div>

  <!-- Footer -->
  <footer class="main-footer">
    <strong>InventarioPro &copy; 2024 Developer By: JuanBv</strong>
    Sistema de gestión para pequeños negocios.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 1.0
    </div>
  </footer>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<!-- Toast Container -->
<div aria-live="polite" aria-atomic="true" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 350px;">
  <div id="toast-container"></div>
</div>

<style>
.toast {
    min-width: 350px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    border: none;
}
.toast-header {
    padding: 12px 16px;
    font-weight: 600;
}
.toast-body {
    padding: 12px 16px;
    font-size: 14px;
    line-height: 1.4;
}
.toast-success {
    border-left: 4px solid #28a745;
}
.toast-error {
    border-left: 4px solid #dc3545;
}
.toast-warning {
    border-left: 4px solid #ffc107;
}
.toast-info {
    border-left: 4px solid #17a2b8;
}
</style>

<script>
// Sistema de Toast Notifications Mejorado
function showToast(message, type = 'info', title = '') {
    var toastId = 'toast-' + Date.now();
    var config = {
        'success': {
            icon: 'fas fa-check-circle',
            color: '#28a745',
            bgColor: '#d4edda',
            title: title || '✓ Éxito'
        },
        'error': {
            icon: 'fas fa-exclamation-triangle',
            color: '#dc3545',
            bgColor: '#f8d7da',
            title: title || '✗ Error'
        },
        'warning': {
            icon: 'fas fa-exclamation-circle',
            color: '#856404',
            bgColor: '#fff3cd',
            title: title || '⚠ Advertencia'
        },
        'info': {
            icon: 'fas fa-info-circle',
            color: '#0c5460',
            bgColor: '#d1ecf1',
            title: title || 'ℹ Información'
        }
    };
    
    var cfg = config[type];
    
    var toastHtml = `
        <div id="${toastId}" class="toast toast-${type}" role="alert" aria-live="assertive" aria-atomic="true" data-delay="5000" style="background-color: ${cfg.bgColor};">
            <div class="toast-header" style="background-color: ${cfg.bgColor}; border-bottom: 1px solid ${cfg.color}20;">
                <i class="${cfg.icon} mr-2" style="color: ${cfg.color}; font-size: 16px;"></i>
                <strong class="mr-auto" style="color: ${cfg.color};">${cfg.title}</strong>
                <button type="button" class="ml-2 mb-1 close" data-dismiss="toast" aria-label="Close" style="color: ${cfg.color};">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="toast-body" style="color: ${cfg.color};">
                ${message}
            </div>
        </div>
    `;
    
    $('#toast-container').append(toastHtml);
    $('#' + toastId).toast('show');
    
    // Remover del DOM después de que se oculte
    $('#' + toastId).on('hidden.bs.toast', function() {
        $(this).remove();
    });
}

// Convertir alertas existentes a toasts (sin parpadeo)
$(document).ready(function() {
    // Ocultar todas las alertas inmediatamente
    $('.alert').hide();
    
    // Procesar cada alerta
    $('.alert').each(function() {
        var alert = $(this);
        var message = alert.text().trim();
        var type = 'info';
        
        if (alert.hasClass('alert-success')) {
            type = 'success';
        } else if (alert.hasClass('alert-danger')) {
            type = 'error';
        } else if (alert.hasClass('alert-warning')) {
            type = 'warning';
        }
        
        // Limpiar mensaje de caracteres especiales
        var cleanMessage = message.replace(/[\u{1F300}-\u{1F9FF}]/gu, '').replace(/⚠️|✅|❌/g, '').trim();
        
        if (cleanMessage) {
            // Mostrar toast después de un pequeño delay para que la página cargue
            setTimeout(function() {
                showToast(cleanMessage, type);
            }, 100);
        }
        
        // Remover la alerta del DOM
        alert.remove();
    });
});
</script>
</body>
</html>