<?php return array (
  'adminlte' => 
  array (
    'title' => 'SIGHO v2',
    'title_prefix' => '',
    'title_postfix' => '',
    'use_ico_only' => false,
    'use_full_favicon' => false,
    'google_fonts' => 
    array (
      'allowed' => true,
    ),
    'logo' => '<b >SIGHO</b> v2',
    'logo_img' => 'vendor/adminlte/dist/img/ssu.png',
    'logo_img_class' => 'brand-image img-circle elevation-3',
    'logo_img_xl' => NULL,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => 'Admin Logo',
    'auth_logo' => 
    array (
      'enabled' => false,
      'img' => 
      array (
        'path' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
        'alt' => 'Auth Logo',
        'class' => '',
        'width' => 50,
        'height' => 50,
      ),
    ),
    'preloader' => 
    array (
      'enabled' => true,
      'mode' => 'fullscreen',
      'img' => 
      array (
        'path' => 'vendor/adminlte/dist/img/logosighov2.png',
        'alt' => 'AdminLTE Preloader Image',
        'effect' => 'animation__shake',
        'width' => 600,
        'height' => 400,
      ),
    ),
    'usermenu_enabled' => true,
    'usermenu_header' => true,
    'usermenu_header_class' => 'bg-default',
    'usermenu_image' => false,
    'usermenu_desc' => false,
    'usermenu_profile_url' => false,
    'layout_topnav' => NULL,
    'layout_boxed' => NULL,
    'layout_fixed_sidebar' => NULL,
    'layout_fixed_navbar' => NULL,
    'layout_fixed_footer' => NULL,
    'layout_dark_mode' => NULL,
    'classes_auth_card' => 'card-outline card-primary',
    'classes_auth_header' => '',
    'classes_auth_body' => '',
    'classes_auth_footer' => '',
    'classes_auth_icon' => '',
    'classes_auth_btn' => 'btn-flat btn-primary',
    'classes_body' => '',
    'classes_brand' => '',
    'classes_brand_text' => '',
    'classes_content_wrapper' => '',
    'classes_content_header' => '',
    'classes_content' => '',
    'classes_sidebar' => 'sidebar-dark-default elevation-4',
    'classes_sidebar_nav' => '',
    'classes_topnav' => 'navbar-white navbar-light',
    'classes_topnav_nav' => 'navbar-expand',
    'classes_topnav_container' => 'container',
    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_collapse_auto_size' => false,
    'sidebar_collapse_remember' => false,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'l',
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 300,
    'right_sidebar' => true,
    'right_sidebar_icon' => 'fas fa-cogs',
    'right_sidebar_theme' => 'dark',
    'right_sidebar_slide' => true,
    'right_sidebar_push' => true,
    'right_sidebar_scrollbar_theme' => 'os-theme-light',
    'right_sidebar_scrollbar_auto_hide' => 'l',
    'use_route_url' => false,
    'dashboard_url' => 'dashboard',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => 'register',
    'password_reset_url' => 'password/reset',
    'password_email_url' => 'password/email',
    'profile_url' => false,
    'enabled_laravel_mix' => false,
    'laravel_mix_css_path' => 'css/app.css',
    'laravel_mix_js_path' => 'js/app.js',
    'menu' => 
    array (
      0 => 
      array (
        'type' => 'navbar-search',
        'text' => 'Buscar',
        'topnav_right' => true,
      ),
      1 => 
      array (
        'type' => 'fullscreen-widget',
        'topnav_right' => true,
      ),
      2 => 
      array (
        'text' => 'Notificaciones',
        'url' => 'admin/notificaciones/index',
        'icon' => 'fas fa-fw fa-bell',
      ),
      3 => 
      array (
        'type' => 'sidebar-menu-search',
        'text' => 'Buscar',
      ),
      4 => 
      array (
        'text' => 'Panel Principal',
        'url' => '/dashboard',
      ),
      5 => 
      array (
        'header' => 'MENÚ',
      ),
      6 => 
      array (
        'text' => 'Administración',
        'url' => '',
        'icon' => 'fas fa-fw fa fa-cogs text-info ui-draggable',
        'submenu' => 
        array (
          0 => 
          array (
            'text' => 'Clase Aportante',
            'url' => 'admin/Apo/ClaseAportante/index',
            'icon' => 'nav-icon far fa fa-list-alt text-default',
            'can' => 'super-admin-only',
          ),
          1 => 
          array (
            'text' => 'Validar Personas Asuss',
            'url' => 'admin/ValidarPersonasAsuss/index',
            'icon' => 'nav-icon far fa fa-users text-default',
            'can' => 'super-admin-only',
          ),
          2 => 
          array (
            'text' => 'Zonas',
            'url' => 'admin/zonas/index',
            'icon' => 'nav-icon far fa fa-globe text-default',
            'can' => 'menu.zonas',
          ),
          3 => 
          array (
            'text' => 'Unidades',
            'url' => 'admin/unidades/index',
            'icon' => 'nav-icon far fa fa-globe text-default',
            'can' => 'super-admin-only',
          ),
          4 => 
          array (
            'text' => 'Personal SSU',
            'url' => 'admin/personal_ssu/index',
            'icon' => 'nav-icon far fa fa-globe text-default',
            'can' => 'super-admin-only',
          ),
          5 => 
          array (
            'text' => 'Roles y Permisos',
            'url' => 'admin/RolesPermisos/index',
            'icon' => 'nav-icon far fa fa-unlock-alt text-default',
            'can' => 'super-admin-only',
          ),
          6 => 
          array (
            'text' => 'Usuarios',
            'url' => 'admin/Usuarios/index',
            'icon' => 'nav-icon far fa fa-user-secret text-default',
            'can' => 'menu.usuarios',
          ),
          7 => 
          array (
            'text' => 'Videos',
            'url' => 'admin/videos/index',
            'icon' => 'nav-icon fas fa-video text-default',
            'can' => 'super-admin-only',
          ),
          8 => 
          array (
            'text' => 'Imagenes',
            'url' => 'admin/imagenes/index',
            'icon' => 'nav-icon fas fa-image text-default',
            'can' => 'super-admin-only',
          ),
          9 => 
          array (
            'text' => 'Manuales',
            'url' => 'admin/manuales/index',
            'icon' => 'nav-icon fas fa-book text-default',
            'can' => 'super-admin-only',
          ),
          10 => 
          array (
            'text' => 'Pruebas Formales',
            'url' => 'admin/pruebas-formales/index',
            'icon' => 'nav-icon fas fa-grimace text-default',
            'can' => 'super-admin-only',
          ),
        ),
      ),
      7 => 
      array (
        'text' => 'Aportes',
        'url' => '#',
        'icon' => 'nav-icon far fa fa-university text-success',
        'submenu' => 
        array (
          0 => 
          array (
            'text' => 'Ufv',
            'url' => 'aportes/Ufv/index',
            'icon' => 'nav-icon far fa fa-university text-success',
            'can' => 'menu.ufv',
          ),
          1 => 
          array (
            'text' => 'Tasa de Interes',
            'url' => 'aportes/TasaInteres/index',
            'icon' => 'nav-icon far fa fa-university text-success',
            'can' => 'menu.tasa_interes',
          ),
          2 => 
          array (
            'text' => 'Instituciones',
            'url' => '#',
            'icon' => 'nav-icon far fa fa-plus text-success',
            'can' => 'menu.instituciones',
            'submenu' => 
            array (
              0 => 
              array (
                'text' => 'Registro - Administración',
                'url' => 'aportes/Instituciones/index',
                'icon' => 'nav-icon far fa fa-hospital text-info',
                'can' => 'menu.instituciones',
              ),
              1 => 
              array (
                'text' => 'Certificados',
                'url' => 'aportes/Instituciones/Certificados/index',
                'icon' => 'nav-icon far fa fa-book text-info',
              ),
            ),
          ),
          3 => 
          array (
            'text' => 'Aportes Institucionales',
            'url' => '#',
            'icon' => 'nav-icon far fa fa-plus text-success',
            'can' => 'menu.aportes_institucionales',
            'submenu' => 
            array (
              0 => 
              array (
                'text' => 'Planillas de Aportes',
                'url' => 'aportes/AportesInstitucionales/index',
                'icon' => 'nav-icon far fa fa-book text-info',
                'can' => 'menu.aportes_institucionales',
              ),
            ),
          ),
          4 => 
          array (
            'text' => 'Voluntarios',
            'url' => '#',
            'icon' => 'nav-icon far fa fa-plus text-success',
            'submenu' => 
            array (
              0 => 
              array (
                'text' => 'Aportantes Voluntarios',
                'url' => 'aportes/AportantesVoluntarios/index',
                'icon' => 'nav-icon far fa fa-user-plus text-info',
                'can' => 'menu.aportantes_voluntarios',
              ),
              1 => 
              array (
                'text' => 'Aportes Voluntarios',
                'url' => 'aportes/AportesVoluntarios/index',
                'icon' => 'nav-icon far fa fa-address-book text-info',
                'can' => 'menu.aportes_voluntarios',
              ),
            ),
          ),
          5 => 
          array (
            'text' => 'Liquidaciones',
            'url' => '#',
            'icon' => 'nav-icon far fa fa-plus text-success',
            'can' => 'menu.liquidaciones_asuss',
            'submenu' => 
            array (
              0 => 
              array (
                'text' => 'Asuss',
                'url' => 'aportes/Liquidaciones/Asuss/index',
                'icon' => 'nav-icon far fa fa-university text-info',
                'can' => 'menu.liquidaciones_asuss',
              ),
              1 => 
              array (
                'text' => 'Ministerio de Salud',
                'url' => 'aportes/Liquidaciones/Ministerio/index',
                'icon' => 'nav-icon far fa fa-university text-info',
                'can' => 'menu.liquidaciones_ministerio',
              ),
            ),
          ),
          6 => 
          array (
            'text' => 'Extractos',
            'url' => '#',
            'icon' => 'nav-icon far fa fa-plus text-success',
            'can' => 'menu.extracto_persona',
            'submenu' => 
            array (
              0 => 
              array (
                'text' => 'Persona',
                'url' => 'aportes/Extractos/Personas/index',
                'icon' => 'nav-icon far fa fa-user text-info',
                'can' => 'menu.extracto_persona',
              ),
              1 => 
              array (
                'text' => 'Instituciones',
                'url' => 'aportes/Extractos/Instituciones/index',
                'icon' => 'nav-icon far fa fa-book text-info',
                'can' => 'menu.extracto_institucion',
              ),
            ),
          ),
          7 => 
          array (
            'text' => 'Registro Institución',
            'url' => 'aportes/Instituciones/Externos/index',
            'icon' => 'nav-icon far fa fa-plus-square text-danger',
            'can' => 'menu.instituciones_externas',
          ),
          8 => 
          array (
            'text' => 'Aportes Instituciones',
            'url' => 'aportes/AportesInstituciones/Externos/index',
            'icon' => 'nav-icon far fa fa-plus-square text-danger',
            'can' => 'menu.aportes_externos',
          ),
          9 => 
          array (
            'text' => 'Registro Aviso de Baja',
            'url' => 'aportes/AvisoBajaInstitucional/index',
            'icon' => 'nav-icon far fa fa-plus-square text-danger',
            'can' => 'menu.registro_aviso_baja',
          ),
          10 => 
          array (
            'text' => 'Manuales de Usuario',
            'url' => 'aportes/Manuales/Usuarios/index',
            'icon' => 'nav-icon fas fa-tools text-warning',
            'can' => 'menu.manual_aportes_planillaFormato',
          ),
        ),
      ),
      8 => 
      array (
        'text' => 'Afiliacion',
        'url' => '#',
        'icon' => 'fas fa-fw fa fa-users fa-lg text-warning ',
        'submenu' => 
        array (
          0 => 
          array (
            'text' => 'Codigo Institucional',
            'url' => 'afiliacion/AsignacionCodigo/index',
            'icon' => 'nav-icon far fa fa-building text-info',
            'can' => 'menu.codigo_institucional',
          ),
          1 => 
          array (
            'text' => 'Titulares',
            'url' => 'afiliacion/Titulares/index',
            'icon' => 'nav-icon far fa fa-users text-info',
            'can' => 'menu.titulares',
          ),
          2 => 
          array (
            'text' => 'Beneficiarios',
            'url' => 'afiliacion/Beneficiarios/index',
            'icon' => 'nav-icon far fa fa-users text-info',
            'can' => 'menu.beneficiarios',
          ),
          3 => 
          array (
            'text' => 'Estudiantes SSUE',
            'url' => 'afiliacion/Estudiantes/index',
            'icon' => 'nav-icon far fa fa-address-card text-info',
            'submenu' => 
            array (
              0 => 
              array (
                'text' => 'Estudiantes SSUE',
                'url' => 'afiliacion/Estudiantes/index',
                'icon' => 'nav-icon far fa fa-address-card text-info ml-3',
                'can' => 'menu.afiliacion_estudiantes_ssue',
              ),
              1 => 
              array (
                'text' => 'Usuarios SSUE',
                'url' => 'afiliacion/Estudiantes/Usuarios/index',
                'icon' => 'nav-icon fas fa-user-cog text-info ml-3',
                'can' => 'menu.afiliacion_estudiantes_ssue',
              ),
            ),
          ),
          4 => 
          array (
            'text' => 'Afiliados',
            'url' => 'afiliacion/afiliacion/index',
            'icon' => 'nav-icon far fa fa-address-book text-info',
            'can' => 'menu.afiliado_historial',
          ),
          5 => 
          array (
            'text' => 'Preafiliación',
            'url' => 'vigencia/Preafiliacion/index',
            'icon' => 'nav-icon far fa fa-users text-info',
            'can' => 'menu.preafiliacion',
          ),
          6 => 
          array (
            'text' => 'Actualizar mis datos',
            'url' => 'admin/contrastacion/index',
            'icon' => 'nav-icon far fa fa-users text-info',
            'can' => 'menu.actualizacion_datos',
          ),
          7 => 
          array (
            'text' => 'Certificado Afiliación',
            'url' => '#',
            'icon' => 'nav-icon far fa fa-plus text-warning',
            'submenu' => 
            array (
              0 => 
              array (
                'text' => 'Mi Certificado de Afiliación',
                'url' => 'afiliacion/Certificados/Afiliado/index',
                'icon' => 'nav-icon far fa fa-users text-info',
                'can' => 'menu.certificado_afiliado',
              ),
              1 => 
              array (
                'text' => 'Cert. Afiliación SSU',
                'url' => 'afiliacion/Certificados/AfiliacionSSU/index',
                'icon' => 'nav-icon far fa fa-address-book text-info',
                'can' => 'menu.certificados_afiliacion',
              ),
            ),
          ),
          8 => 
          array (
            'text' => 'Afiliacion SSUE',
            'url' => '#',
            'icon' => 'nav-icon far fa fa-plus text-warning',
            'can' => 'menu.afiliacion_ssue',
            'submenu' => 
            array (
              0 => 
              array (
                'text' => 'Solicitud',
                'url' => 'afiliacion/SSUE/afiliacion',
                'icon' => 'nav-icon far fa fa-clipboard text-info',
                'can' => 'menu.afiliacion_ssue',
              ),
              1 => 
              array (
                'text' => 'Seguimiento',
                'url' => 'afiliacion/SSUE/seguimiento',
                'icon' => 'nav-icon far fa fa-eye text-info',
                'can' => 'menu.afiliacion_seguimiento_ssue',
              ),
            ),
          ),
          9 => 
          array (
            'text' => 'Manuales de Usuario',
            'url' => 'afiliacion/Manuales/Usuarios/index',
            'icon' => 'nav-icon fas fa-tools text-warning',
            'can' => 
            array (
              0 => 'menu.manual_afiliacion_express',
              1 => 'menu.manual_afiliacion_ssue_nuevos',
              2 => 'menu.manual_afiliacion_ssue_antiguos',
            ),
          ),
        ),
      ),
      9 => 
      array (
        'text' => 'Vigencia de Derechos',
        'url' => 'admin/settings',
        'icon' => 'fas fa-fw fa fa-blind fa-lg text-primary',
        'submenu' => 
        array (
          0 => 
          array (
            'text' => 'Bajas Institucionales',
            'url' => 'vigencia/BajasInstitucionales/index',
            'icon' => 'nav-icon far fa-address-book text-fedault',
            'can' => 'menu.bajas_asegurados',
          ),
          1 => 
          array (
            'text' => 'Institución Convenio',
            'url' => 'vigencia/institucion/index',
            'icon' => 'nav-icon far fa fa-university text-fedault',
            'can' => 'menu.institucion_convenio',
          ),
          2 => 
          array (
            'text' => 'Seguros Interior',
            'url' => 'vigencia/SegurosInterior/index',
            'icon' => 'nav-icon far fa fa-university text-fedault',
            'can' => 'menu.seguros_interior',
          ),
          3 => 
          array (
            'text' => 'Prestaciones Interior',
            'url' => 'vigencia/SolPrestacionesMedicas/index',
            'icon' => 'nav-icon far fa fa-address-card text-fedault',
            'can' => 'menu.prestaciones_interior',
          ),
          4 => 
          array (
            'text' => 'Bajas Médicas',
            'url' => 'vigencia/BajasMedicas/index',
            'icon' => 'nav-icon far fa fa-file text-fedault',
            'can' => 'menu.baja_medica_hologacion',
          ),
          5 => 
          array (
            'text' => 'Ordenes de Servicio',
            'url' => 'vigencia/OrdenesServicio/index',
            'icon' => 'nav-icon far fa fa-file text-fedault',
            'can' => 'menu.ordenes_servicio_hologacion',
          ),
          6 => 
          array (
            'text' => 'Convenios',
            'url' => 'vigencia/Convenios/index',
            'icon' => 'nav-icon far fa fa-ambulance text-fedault',
            'submenu' => 
            array (
              0 => 
              array (
                'text' => 'Interior',
                'url' => 'vigencia/Convenios/Interior/index',
                'icon' => 'nav-icon far fa fa-hospital text-info',
                'can' => 'menu.convenios_interior',
              ),
              1 => 
              array (
                'text' => 'Emergencias',
                'url' => 'vigencia/Convenios/Emergencias/index',
                'icon' => 'nav-icon far fa fa-book text-info',
                'can' => 'menu.convenios_emergencias',
              ),
            ),
          ),
          7 => 
          array (
            'text' => 'Población Asegurada-QR',
            'url' => 'vigencia/PoblacionAsegurada/index',
            'icon' => 'nav-icon far fa fa-users text-success',
            'can' => 'menu.poblacion_asegurada',
          ),
          8 => 
          array (
            'text' => 'Población Asegurada - Busqueda',
            'url' => 'vigencia/PoblacionAsegurada/busqueda',
            'icon' => 'nav-icon far fa fa-users text-success',
            'can' => 'menu.poblacion_asegurada',
          ),
        ),
      ),
      10 => 
      array (
        'text' => 'Plataforma',
        'url' => 'admin/settings',
        'icon' => 'fas fa-fw fa-heartbeat fa-lg text-danger',
        'submenu' => 
        array (
          0 => 
          array (
            'text' => 'Configuración Médica',
            'icon' => 'fas fa-cogs text-primary',
            'submenu' => 
            array (
              0 => 
              array (
                'text' => 'Especialidades',
                'url' => 'plataforma/Especialidades/index',
                'icon' => 'fas fa-stethoscope text-info ml-3',
                'can' => 'menu.especialidades',
              ),
              1 => 
              array (
                'text' => 'Consultorios',
                'url' => 'plataforma/Consultorios/index',
                'icon' => 'fas fa-clinic-medical text-info ml-3',
                'can' => 'menu.consultorios',
              ),
              2 => 
              array (
                'text' => 'Horarios',
                'url' => 'plataforma/Horarios/index',
                'icon' => 'fas fa-medkit text-info ml-3',
                'can' => 'menu.horarios',
              ),
            ),
          ),
          1 => 
          array (
            'text' => 'Administración',
            'icon' => 'fas fa-tools text-primary',
            'submenu' => 
            array (
              0 => 
              array (
                'text' => 'Feriados',
                'url' => 'plataforma/AdministracionFeriados/index',
                'icon' => 'fas fa-gift text-info ml-3',
                'can' => 'menu.feriados',
              ),
              1 => 
              array (
                'text' => 'Comunicados',
                'url' => 'plataforma/Comunicados/index',
                'icon' => 'fas fa-bullhorn text-info ml-3',
                'can' => 'menu.comunicados',
              ),
              2 => 
              array (
                'text' => 'Gestionar Agenda',
                'url' => 'plataforma/GestionarAgenda/index',
                'icon' => 'fas fa-list text-info ml-3',
                'can' => 'menu.gestionar_agenda',
              ),
            ),
          ),
          2 => 
          array (
            'text' => 'Especialistas',
            'icon' => 'fas fa-user-md text-primary',
            'submenu' => 
            array (
              0 => 
              array (
                'text' => 'Gestión de Especialistas',
                'url' => 'plataforma/Especialistas/index',
                'icon' => 'fas fa-user-md text-info ml-3',
                'can' => 'menu.especialistas',
              ),
              1 => 
              array (
                'text' => 'Suspensión Vacaciones',
                'url' => 'plataforma/Especialistas/suspension',
                'icon' => 'fas fa-briefcase text-info ml-3',
                'can' => 'menu.suspension_vacaciones',
              ),
              2 => 
              array (
                'text' => 'Suspensión Horario',
                'url' => 'plataforma/SuspensionHorario/index',
                'icon' => 'fas fa-hourglass-end text-info ml-3',
                'can' => 'menu.suspension_horarios',
              ),
              3 => 
              array (
                'text' => 'Agenda Especialista',
                'url' => 'plataforma/AgendaEspecialista/index',
                'icon' => 'fas fa-calendar-plus text-info ml-3',
                'can' => 'menu.agenda_especialista',
              ),
            ),
          ),
          3 => 
          array (
            'text' => 'Agendamiento',
            'icon' => 'fas fa-calendar-alt text-primary',
            'submenu' => 
            array (
              0 => 
              array (
                'text' => 'Agenda Plataforma',
                'url' => 'plataforma/Agendamiento/Plataforma/index',
                'icon' => 'fas fa-hospital text-info ml-3',
                'can' => 'menu.agenda_plataforma',
              ),
              1 => 
              array (
                'text' => 'Agendamiento Web',
                'url' => 'plataforma/Agendamiento/Web/index',
                'icon' => 'fas fa-user-plus text-info ml-3',
                'can' => 'menu.agenda_web',
              ),
              2 => 
              array (
                'text' => 'Historial Citas',
                'url' => 'plataforma/HistorialCitas/index',
                'icon' => 'fas fa-history  text-info ml-3',
                'can' => 'plataforma.historial-citas.index',
              ),
              3 => 
              array (
                'text' => 'Anulación de Fichas',
                'url' => 'plataforma/Anulaciones/index',
                'icon' => 'fas fa-user-times text-info ml-3',
                'can' => 'menu.anulacion_fichas',
              ),
            ),
          ),
          4 => 
          array (
            'text' => 'Agendamiento Ecografia',
            'icon' => 'fas fa-x-ray text-info',
            'submenu' => 
            array (
              0 => 
              array (
                'text' => 'Agenda Ecografia',
                'url' => 'plataforma/Agendamiento/Ecografia/AgendaEcografia/index',
                'icon' => 'fas fa-calendar-check text-warning ml-3',
                'can' => 'menu.agenda_ecografia',
              ),
              1 => 
              array (
                'text' => 'Anulación de Fichas',
                'url' => 'plataforma/Agendamiento/Ecografia/AnulacionEcografia/index',
                'icon' => 'fas fa-calendar-times text-warning ml-3',
                'can' => 'menu.anulacion_ecografia',
              ),
              2 => 
              array (
                'text' => 'Suspensión Horario Ecografia',
                'url' => 'plataforma/Agendamiento/Ecografia/SuspensionHorarioEcografia/index',
                'icon' => 'fas fa-calendar-times text-warning ml-3',
                'can' => 'menu.suspension_ecografia',
              ),
            ),
          ),
        ),
      ),
      11 => 
      array (
        'text' => 'Archivo Clínico',
        'url' => '',
        'icon' => 'fas fa-hospital-user text-info ',
        'submenu' => 
        array (
          0 => 
          array (
            'text' => 'Agendas Diarias',
            'url' => 'ArchivoClinico/ArchivoClinico/index',
            'icon' => 'fas fa-notes-medical text-info ml-3',
            'can' => 'menu.agendas_diarias',
          ),
          1 => 
          array (
            'text' => 'Lista Agendas',
            'url' => 'ArchivoClinico/ListaAgenda/index',
            'icon' => 'fas fa-book text-info ml-3',
            'can' => 'menu.lista_agenda_archivo_clinico',
          ),
        ),
      ),
      12 => 
      array (
        'text' => 'Atención médica',
        'url' => 'admin/settings',
        'icon' => 'fas fa-fw fa-user-md fa-lg text-primary',
        'submenu' => 
        array (
          0 => 
          array (
            'text' => 'Mis Recetas',
            'url' => 'atencion_medica/MisRecetas/index',
            'icon' => 'fas fa-fw fa-file-medical text-success ml-3',
            'can' => 'menu.mis_recetas',
          ),
        ),
      ),
      13 => 
      array (
        'text' => 'Actualización de datos',
        'url' => 'admin/actualizar_datos/index',
        'icon' => 'fas fa-pen-square fa-lg text-warning',
        'can' => 'menu.actualizacion_datos_afiliacion',
      ),
      14 => 
      array (
        'text' => 'change_password',
        'url' => 'admin/cambiocontrasenia/index',
        'icon' => 'fas fa-fw fa-lock',
      ),
    ),
    'filters' => 
    array (
      0 => 'JeroenNoten\\LaravelAdminLte\\Menu\\Filters\\GateFilter',
      1 => 'JeroenNoten\\LaravelAdminLte\\Menu\\Filters\\HrefFilter',
      2 => 'JeroenNoten\\LaravelAdminLte\\Menu\\Filters\\SearchFilter',
      3 => 'JeroenNoten\\LaravelAdminLte\\Menu\\Filters\\ActiveFilter',
      4 => 'JeroenNoten\\LaravelAdminLte\\Menu\\Filters\\ClassesFilter',
      5 => 'JeroenNoten\\LaravelAdminLte\\Menu\\Filters\\LangFilter',
      6 => 'JeroenNoten\\LaravelAdminLte\\Menu\\Filters\\DataFilter',
    ),
    'plugins' => 
    array (
      'Datatables' => 
      array (
        'active' => false,
        'files' => 
        array (
          0 => 
          array (
            'type' => 'js',
            'asset' => false,
            'location' => '//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js',
          ),
          1 => 
          array (
            'type' => 'js',
            'asset' => false,
            'location' => '//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js',
          ),
          2 => 
          array (
            'type' => 'css',
            'asset' => false,
            'location' => '//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css',
          ),
        ),
      ),
      'Select2' => 
      array (
        'active' => true,
        'files' => 
        array (
          0 => 
          array (
            'type' => 'js',
            'asset' => true,
            'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js',
          ),
          1 => 
          array (
            'type' => 'css',
            'asset' => true,
            'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.css',
          ),
        ),
      ),
      'Chartjs' => 
      array (
        'active' => false,
        'files' => 
        array (
          0 => 
          array (
            'type' => 'js',
            'asset' => false,
            'location' => '//cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.0/Chart.bundle.min.js',
          ),
        ),
      ),
      'Sweetalert2' => 
      array (
        'active' => true,
        'files' => 
        array (
          0 => 
          array (
            'type' => 'js',
            'asset' => true,
            'location' => '//cdn.jsdelivr.net/npm/sweetalert2@11',
          ),
        ),
      ),
      'Pace' => 
      array (
        'active' => false,
        'files' => 
        array (
          0 => 
          array (
            'type' => 'css',
            'asset' => false,
            'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/themes/blue/pace-theme-center-radar.min.css',
          ),
          1 => 
          array (
            'type' => 'js',
            'asset' => false,
            'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/pace.min.js',
          ),
        ),
      ),
    ),
    'iframe' => 
    array (
      'default_tab' => 
      array (
        'url' => NULL,
        'title' => NULL,
      ),
      'buttons' => 
      array (
        'close' => true,
        'close_all' => true,
        'close_all_other' => true,
        'scroll_left' => true,
        'scroll_right' => true,
        'fullscreen' => true,
      ),
      'options' => 
      array (
        'loading_screen' => 1000,
        'auto_show_new_tab' => true,
        'use_navbar_items' => true,
      ),
    ),
    'livewire' => true,
  ),
  'app' => 
  array (
    'host_server_socket_io' => 'http://192.168.1.84:6001',
    'name' => 'Laravel',
    'env' => 'local',
    'debug' => true,
    'url' => 'http://localhost',
    'asset_url' => '/',
    'timezone' => 'America/La_Paz',
    'locale' => 'es',
    'fallback_locale' => 'en',
    'faker_locale' => 'en_US',
    'key' => 'base64:I3MAvbHvm0m0sApWoEU4ZyGugtnR/IDaL6AtVLZFnB0=',
    'cipher' => 'AES-256-CBC',
    'maintenance' => 
    array (
      'driver' => 'file',
    ),
    'providers' => 
    array (
      0 => 'Illuminate\\Auth\\AuthServiceProvider',
      1 => 'Illuminate\\Broadcasting\\BroadcastServiceProvider',
      2 => 'Illuminate\\Bus\\BusServiceProvider',
      3 => 'Illuminate\\Cache\\CacheServiceProvider',
      4 => 'Illuminate\\Foundation\\Providers\\ConsoleSupportServiceProvider',
      5 => 'Illuminate\\Cookie\\CookieServiceProvider',
      6 => 'Illuminate\\Database\\DatabaseServiceProvider',
      7 => 'Illuminate\\Encryption\\EncryptionServiceProvider',
      8 => 'Illuminate\\Filesystem\\FilesystemServiceProvider',
      9 => 'Illuminate\\Foundation\\Providers\\FoundationServiceProvider',
      10 => 'Illuminate\\Hashing\\HashServiceProvider',
      11 => 'Illuminate\\Mail\\MailServiceProvider',
      12 => 'Illuminate\\Notifications\\NotificationServiceProvider',
      13 => 'Illuminate\\Pagination\\PaginationServiceProvider',
      14 => 'Illuminate\\Pipeline\\PipelineServiceProvider',
      15 => 'Illuminate\\Queue\\QueueServiceProvider',
      16 => 'Illuminate\\Redis\\RedisServiceProvider',
      17 => 'Illuminate\\Auth\\Passwords\\PasswordResetServiceProvider',
      18 => 'Illuminate\\Session\\SessionServiceProvider',
      19 => 'Illuminate\\Translation\\TranslationServiceProvider',
      20 => 'Illuminate\\Validation\\ValidationServiceProvider',
      21 => 'Illuminate\\View\\ViewServiceProvider',
      22 => 'App\\Providers\\AppServiceProvider',
      23 => 'App\\Providers\\AuthServiceProvider',
      24 => 'App\\Providers\\EventServiceProvider',
      25 => 'App\\Providers\\RouteServiceProvider',
      26 => 'Barryvdh\\DomPDF\\ServiceProvider',
      27 => 'Barryvdh\\Snappy\\ServiceProvider',
    ),
    'aliases' => 
    array (
      'App' => 'Illuminate\\Support\\Facades\\App',
      'Arr' => 'Illuminate\\Support\\Arr',
      'Artisan' => 'Illuminate\\Support\\Facades\\Artisan',
      'Auth' => 'Illuminate\\Support\\Facades\\Auth',
      'Blade' => 'Illuminate\\Support\\Facades\\Blade',
      'Broadcast' => 'Illuminate\\Support\\Facades\\Broadcast',
      'Bus' => 'Illuminate\\Support\\Facades\\Bus',
      'Cache' => 'Illuminate\\Support\\Facades\\Cache',
      'Config' => 'Illuminate\\Support\\Facades\\Config',
      'Cookie' => 'Illuminate\\Support\\Facades\\Cookie',
      'Crypt' => 'Illuminate\\Support\\Facades\\Crypt',
      'Date' => 'Illuminate\\Support\\Facades\\Date',
      'DB' => 'Illuminate\\Support\\Facades\\DB',
      'Eloquent' => 'Illuminate\\Database\\Eloquent\\Model',
      'Event' => 'Illuminate\\Support\\Facades\\Event',
      'File' => 'Illuminate\\Support\\Facades\\File',
      'Gate' => 'Illuminate\\Support\\Facades\\Gate',
      'Hash' => 'Illuminate\\Support\\Facades\\Hash',
      'Http' => 'Illuminate\\Support\\Facades\\Http',
      'Js' => 'Illuminate\\Support\\Js',
      'Lang' => 'Illuminate\\Support\\Facades\\Lang',
      'Log' => 'Illuminate\\Support\\Facades\\Log',
      'Mail' => 'Illuminate\\Support\\Facades\\Mail',
      'Notification' => 'Illuminate\\Support\\Facades\\Notification',
      'Number' => 'Illuminate\\Support\\Number',
      'Password' => 'Illuminate\\Support\\Facades\\Password',
      'Process' => 'Illuminate\\Support\\Facades\\Process',
      'Queue' => 'Illuminate\\Support\\Facades\\Queue',
      'RateLimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
      'Redirect' => 'Illuminate\\Support\\Facades\\Redirect',
      'Request' => 'Illuminate\\Support\\Facades\\Request',
      'Response' => 'Illuminate\\Support\\Facades\\Response',
      'Route' => 'Illuminate\\Support\\Facades\\Route',
      'Schema' => 'Illuminate\\Support\\Facades\\Schema',
      'Session' => 'Illuminate\\Support\\Facades\\Session',
      'Storage' => 'Illuminate\\Support\\Facades\\Storage',
      'Str' => 'Illuminate\\Support\\Str',
      'URL' => 'Illuminate\\Support\\Facades\\URL',
      'Validator' => 'Illuminate\\Support\\Facades\\Validator',
      'View' => 'Illuminate\\Support\\Facades\\View',
      'Vite' => 'Illuminate\\Support\\Facades\\Vite',
      'DomPDF' => 'Barryvdh\\DomPDF\\Facade\\Pdf',
      'SnappyPDF' => 'Barryvdh\\Snappy\\Facades\\SnappyPdf',
      'SnappyImage' => 'Barryvdh\\Snappy\\Facades\\SnappyImage',
    ),
  ),
  'auth' => 
  array (
    'defaults' => 
    array (
      'guard' => 'web',
      'passwords' => 'users',
    ),
    'guards' => 
    array (
      'web' => 
      array (
        'driver' => 'session',
        'provider' => 'users',
      ),
      'sanctum' => 
      array (
        'driver' => 'sanctum',
        'provider' => NULL,
      ),
    ),
    'providers' => 
    array (
      'users' => 
      array (
        'driver' => 'eloquent',
        'model' => 'App\\Models\\User',
      ),
    ),
    'passwords' => 
    array (
      'users' => 
      array (
        'provider' => 'users',
        'table' => 'password_reset_tokens',
        'expire' => 60,
        'throttle' => 60,
      ),
    ),
    'password_timeout' => 10800,
  ),
  'broadcasting' => 
  array (
    'default' => 'log',
    'connections' => 
    array (
      'pusher' => 
      array (
        'driver' => 'pusher',
        'key' => '',
        'secret' => '',
        'app_id' => '',
        'options' => 
        array (
          'host' => 'api-mt1.pusher.com',
          'port' => '443',
          'scheme' => 'https',
          'encrypted' => true,
          'useTLS' => true,
        ),
        'client_options' => 
        array (
        ),
      ),
      'ably' => 
      array (
        'driver' => 'ably',
        'key' => NULL,
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
      ),
      'log' => 
      array (
        'driver' => 'log',
      ),
      'null' => 
      array (
        'driver' => 'null',
      ),
    ),
  ),
  'cache' => 
  array (
    'default' => 'file',
    'stores' => 
    array (
      'apc' => 
      array (
        'driver' => 'apc',
      ),
      'array' => 
      array (
        'driver' => 'array',
        'serialize' => false,
      ),
      'database' => 
      array (
        'driver' => 'database',
        'table' => 'cache',
        'connection' => NULL,
        'lock_connection' => NULL,
      ),
      'file' => 
      array (
        'driver' => 'file',
        'path' => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\storage\\framework/cache/data',
      ),
      'memcached' => 
      array (
        'driver' => 'memcached',
        'persistent_id' => NULL,
        'sasl' => 
        array (
          0 => NULL,
          1 => NULL,
        ),
        'options' => 
        array (
        ),
        'servers' => 
        array (
          0 => 
          array (
            'host' => '192.168.2.78',
            'port' => 11211,
            'weight' => 100,
          ),
        ),
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'cache',
        'lock_connection' => 'default',
      ),
      'dynamodb' => 
      array (
        'driver' => 'dynamodb',
        'key' => '',
        'secret' => '',
        'region' => 'us-east-1',
        'table' => 'cache',
        'endpoint' => NULL,
      ),
      'octane' => 
      array (
        'driver' => 'octane',
      ),
    ),
    'prefix' => 'sighov2',
  ),
  'cors' => 
  array (
    'paths' => 
    array (
      0 => 'api/*',
      1 => 'sanctum/csrf-cookie',
    ),
    'allowed_methods' => 
    array (
      0 => '*',
    ),
    'allowed_origins' => 
    array (
      0 => '*',
    ),
    'allowed_origins_patterns' => 
    array (
    ),
    'allowed_headers' => 
    array (
      0 => '*',
    ),
    'exposed_headers' => 
    array (
    ),
    'max_age' => 0,
    'supports_credentials' => false,
  ),
  'database' => 
  array (
    'default' => 'pgsql',
    'connections' => 
    array (
      'sqlite' => 
      array (
        'driver' => 'sqlite',
        'url' => NULL,
        'database' => 'sighov2',
        'prefix' => '',
        'foreign_key_constraints' => true,
      ),
      'mysql' => 
      array (
        'driver' => 'mysql',
        'url' => NULL,
        'host' => '172.16.0.102',
        'port' => '5432',
        'database' => 'sighov2',
        'username' => 'postgres',
        'password' => 'desarrollo',
        'unix_socket' => '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => '',
        'prefix_indexes' => true,
        'strict' => true,
        'engine' => NULL,
        'options' => 
        array (
        ),
      ),
      'pgsql' => 
      array (
        'driver' => 'pgsql',
        'url' => NULL,
        'host' => '172.16.0.102',
        'port' => '5432',
        'database' => 'sighov2',
        'username' => 'postgres',
        'password' => 'desarrollo',
        'charset' => 'utf8',
        'prefix' => '',
        'prefix_indexes' => true,
        'search_path' => 'administracion,public',
        'sslmode' => 'prefer',
        'logging' => true,
      ),
      'sqlsrv' => 
      array (
        'driver' => 'sqlsrv',
        'host' => 'localhost',
        'database' => 'forge',
        'username' => 'forge',
        'password' => '',
        'charset' => 'utf8',
        'prefix' => '',
        'encrypt' => true,
        'trust_server_certificate' => true,
      ),
      'AportesG2' => 
      array (
        'driver' => 'sqlsrv',
        'host' => 'localhost',
        'database' => 'forge',
        'username' => 'forge',
        'password' => '',
        'charset' => 'utf8',
        'prefix' => '',
        'encrypt' => true,
        'trust_server_certificate' => true,
      ),
      'VigenciaG2' => 
      array (
        'driver' => 'sqlsrv',
        'host' => 'localhost',
        'database' => 'forge',
        'username' => 'forge',
        'password' => '',
        'charset' => 'utf8',
        'prefix' => '',
        'encrypt' => true,
        'trust_server_certificate' => true,
      ),
    ),
    'migrations' => 'migrations',
    'redis' => 
    array (
      'client' => 'predis',
      'options' => 
      array (
        'cluster' => 'redis',
        'prefix' => 'laravel_database_',
      ),
      'default' => 
      array (
        'url' => NULL,
        'host' => '192.168.2.71',
        'username' => NULL,
        'password' => NULL,
        'port' => '6379',
        'database' => '0',
      ),
      'cache' => 
      array (
        'url' => NULL,
        'host' => '192.168.2.71',
        'username' => NULL,
        'password' => NULL,
        'port' => '6379',
        'database' => '1',
      ),
    ),
  ),
  'dompdf' => 
  array (
    'show_warnings' => false,
    'public_path' => NULL,
    'convert_entities' => true,
    'options' => 
    array (
      'font_dir' => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\storage\\fonts',
      'font_cache' => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\storage\\fonts',
      'temp_dir' => 'C:\\Users\\TIC-HP\\AppData\\Local\\Temp',
      'chroot' => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev',
      'allowed_protocols' => 
      array (
        'file://' => 
        array (
          'rules' => 
          array (
          ),
        ),
        'http://' => 
        array (
          'rules' => 
          array (
          ),
        ),
        'https://' => 
        array (
          'rules' => 
          array (
          ),
        ),
      ),
      'log_output_file' => NULL,
      'enable_font_subsetting' => false,
      'pdf_backend' => 'CPDF',
      'default_media_type' => 'screen',
      'default_paper_size' => 'letter',
      'default_paper_orientation' => 'portrait',
      'default_font' => 'serif',
      'dpi' => 96,
      'enable_php' => false,
      'enable_javascript' => true,
      'enable_remote' => true,
      'font_height_ratio' => 1.1,
      'enable_html5_parser' => true,
      'remote_enabled' => true,
    ),
  ),
  'filesystems' => 
  array (
    'default' => 'local',
    'disks' => 
    array (
      'local' => 
      array (
        'driver' => 'local',
        'root' => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\storage\\app',
        'throw' => false,
      ),
      'public' => 
      array (
        'driver' => 'local',
        'root' => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\storage\\app/public',
        'url' => 'http://localhost/storage',
        'visibility' => 'public',
        'throw' => false,
      ),
      's3' => 
      array (
        'driver' => 's3',
        'key' => '',
        'secret' => '',
        'region' => 'us-east-1',
        'bucket' => '',
        'url' => NULL,
        'endpoint' => NULL,
        'use_path_style_endpoint' => false,
        'throw' => false,
      ),
      'ftp' => 
      array (
        'driver' => 'ftp',
        'host' => '192.168.2.70',
        'username' => 'usuarioftp',
        'password' => '987',
        'root' => '/',
        'ssl' => false,
      ),
      'videos' => 
      array (
        'driver' => 'local',
        'root' => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\public\\videos',
        'url' => 'http://localhost/videos',
        'visibility' => 'public',
      ),
      'images_login' => 
      array (
        'driver' => 'local',
        'root' => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\public\\images/imagenes_login',
        'url' => 'http://localhost/images/imagenes_login',
        'visibility' => 'public',
      ),
    ),
    'links' => 
    array (
      'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\public\\storage' => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\storage\\app/public',
    ),
  ),
  'hashing' => 
  array (
    'driver' => 'bcrypt',
    'bcrypt' => 
    array (
      'rounds' => 10,
    ),
    'argon' => 
    array (
      'memory' => 65536,
      'threads' => 1,
      'time' => 4,
    ),
  ),
  'livewire' => 
  array (
    'class_namespace' => 'App\\Livewire',
    'view_path' => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\resources\\views/livewire',
    'layout' => 'components.layouts.app',
    'lazy_placeholder' => NULL,
    'temporary_file_upload' => 
    array (
      'disk' => 'local',
      'rules' => 
      array (
        0 => 'required',
        1 => 'file',
        2 => 'max:122880',
      ),
      'directory' => 'livewire-tmp',
      'middleware' => NULL,
      'preview_mimes' => 
      array (
        0 => 'png',
        1 => 'gif',
        2 => 'bmp',
        3 => 'svg',
        4 => 'wav',
        5 => 'mp4',
        6 => 'mov',
        7 => 'avi',
        8 => 'wmv',
        9 => 'mp3',
        10 => 'm4a',
        11 => 'jpg',
        12 => 'jpeg',
        13 => 'mpga',
        14 => 'webp',
        15 => 'wma',
        16 => 'pdf',
        17 => 'docx',
      ),
      'max_upload_time' => 30,
      'cleanup' => true,
    ),
    'render_on_redirect' => false,
    'legacy_model_binding' => false,
    'inject_assets' => true,
    'navigate' => 
    array (
      'show_progress_bar' => true,
      'progress_bar_color' => '#2299dd',
    ),
    'inject_morph_markers' => true,
    'pagination_theme' => 'bootstrap',
  ),
  'livewire-powergrid' => 
  array (
    'theme' => 'PowerComponents\\LivewirePowerGrid\\Themes\\Bootstrap5',
    'plugins' => 
    array (
      'flatpickr' => 
      array (
        'locales' => 
        array (
          'pt_BR' => 
          array (
            'locale' => 'pt',
            'dateFormat' => 'd/m/Y H:i',
            'enableTime' => true,
            'time_24hr' => true,
          ),
        ),
      ),
      'select' => 
      array (
        'default' => 'tom',
        'tom' => 
        array (
          'plugins' => 
          array (
            'clear_button' => 
            array (
              'title' => 'Remove all selected options',
            ),
          ),
        ),
        'slim' => 
        array (
          'settings' => 
          array (
            'alwaysOpen' => false,
          ),
        ),
      ),
    ),
    'filter' => 'inline',
    'persist_driver' => 'cookies',
    'cached_data' => true,
    'check_version' => false,
    'exportable' => 
    array (
      'default' => 'openspout_v4',
      'openspout_v4' => 
      array (
        'xlsx' => 'PowerComponents\\LivewirePowerGrid\\Components\\Exports\\OpenSpout\\v4\\ExportToXLS',
        'csv' => 'PowerComponents\\LivewirePowerGrid\\Components\\Exports\\OpenSpout\\v4\\ExportToCsv',
      ),
      'openspout_v3' => 
      array (
        'xlsx' => 'PowerComponents\\LivewirePowerGrid\\Components\\Exports\\OpenSpout\\v3\\ExportToXLS',
        'csv' => 'PowerComponents\\LivewirePowerGrid\\Components\\Exports\\OpenSpout\\v3\\ExportToCsv',
      ),
    ),
    'auto_discover_models_paths' => 
    array (
      0 => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\app\\Models',
    ),
  ),
  'logging' => 
  array (
    'default' => 'stack',
    'deprecations' => 
    array (
      'channel' => NULL,
      'trace' => false,
    ),
    'channels' => 
    array (
      'stack' => 
      array (
        'driver' => 'stack',
        'channels' => 
        array (
          0 => 'single',
        ),
        'ignore_exceptions' => false,
      ),
      'single' => 
      array (
        'driver' => 'single',
        'path' => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\storage\\logs/laravel.log',
        'level' => 'debug',
      ),
      'daily' => 
      array (
        'driver' => 'daily',
        'path' => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\storage\\logs/laravel.log',
        'level' => 'debug',
        'days' => 14,
      ),
      'slack' => 
      array (
        'driver' => 'slack',
        'url' => NULL,
        'username' => 'Laravel Log',
        'emoji' => ':boom:',
        'level' => 'debug',
      ),
      'papertrail' => 
      array (
        'driver' => 'monolog',
        'level' => 'debug',
        'handler' => 'Monolog\\Handler\\SyslogUdpHandler',
        'handler_with' => 
        array (
          'host' => NULL,
          'port' => NULL,
          'connectionString' => 'tls://:',
        ),
      ),
      'stderr' => 
      array (
        'driver' => 'monolog',
        'level' => 'debug',
        'handler' => 'Monolog\\Handler\\StreamHandler',
        'formatter' => NULL,
        'with' => 
        array (
          'stream' => 'php://stderr',
        ),
      ),
      'syslog' => 
      array (
        'driver' => 'syslog',
        'level' => 'debug',
      ),
      'errorlog' => 
      array (
        'driver' => 'errorlog',
        'level' => 'debug',
      ),
      'null' => 
      array (
        'driver' => 'monolog',
        'handler' => 'Monolog\\Handler\\NullHandler',
      ),
      'emergency' => 
      array (
        'path' => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\storage\\logs/laravel.log',
      ),
    ),
  ),
  'mail' => 
  array (
    'default' => 'smtp',
    'mailers' => 
    array (
      'smtp' => 
      array (
        'transport' => 'smtp',
        'host' => 'mail.ssulapaz.org',
        'port' => '587',
        'encryption' => 'tls',
        'username' => 'sigho@ssulapaz.org',
        'password' => 'S1GH0v2',
        'timeout' => NULL,
        'local_domain' => NULL,
      ),
      'ses' => 
      array (
        'transport' => 'ses',
      ),
      'mailgun' => 
      array (
        'transport' => 'mailgun',
      ),
      'postmark' => 
      array (
        'transport' => 'postmark',
      ),
      'sendmail' => 
      array (
        'transport' => 'sendmail',
        'path' => '/usr/sbin/sendmail -bs -i',
      ),
      'log' => 
      array (
        'transport' => 'log',
        'channel' => NULL,
      ),
      'array' => 
      array (
        'transport' => 'array',
      ),
      'failover' => 
      array (
        'transport' => 'failover',
        'mailers' => 
        array (
          0 => 'smtp',
          1 => 'log',
        ),
      ),
    ),
    'from' => 
    array (
      'address' => 'sigho@ssulapaz.org',
      'name' => 'SSU LA PAZ - SIGHO V2',
    ),
    'markdown' => 
    array (
      'theme' => 'default',
      'paths' => 
      array (
        0 => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\resources\\views/vendor/mail',
      ),
    ),
  ),
  'onesignal' => 
  array (
    'app_id' => NULL,
    'rest_api_url' => 'https://api.onesignal.com',
    'rest_api_key' => NULL,
    'user_auth_key' => NULL,
    'guzzle_client_timeout' => 0,
  ),
  'permission' => 
  array (
    'models' => 
    array (
      'permission' => 'App\\Models\\Administracion\\Permission',
      'role' => 'App\\Models\\Administracion\\Role',
    ),
    'table_names' => 
    array (
      'roles' => 'roles',
      'permissions' => 'permissions',
      'model_has_permissions' => 'model_has_permissions',
      'model_has_roles' => 'model_has_roles',
      'role_has_permissions' => 'role_has_permissions',
    ),
    'column_names' => 
    array (
      'role_pivot_key' => NULL,
      'permission_pivot_key' => NULL,
      'model_morph_key' => 'model_id',
      'team_foreign_key' => 'team_id',
    ),
    'register_permission_check_method' => true,
    'register_octane_reset_listener' => false,
    'teams' => false,
    'use_passport_client_credentials' => false,
    'display_permission_in_exception' => false,
    'display_role_in_exception' => false,
    'enable_wildcard_permission' => false,
    'cache' => 
    array (
      'expiration_time' => 
      \DateInterval::__set_state(array(
         'from_string' => true,
         'date_string' => '24 hours',
      )),
      'key' => 'spatie.permission.cache',
      'store' => 'default',
    ),
  ),
  'queue' => 
  array (
    'default' => 'redis',
    'connections' => 
    array (
      'sync' => 
      array (
        'driver' => 'sync',
      ),
      'database' => 
      array (
        'driver' => 'database',
        'table' => 'jobs',
        'queue' => 'default',
        'retry_after' => 90,
        'after_commit' => false,
      ),
      'beanstalkd' => 
      array (
        'driver' => 'beanstalkd',
        'host' => 'localhost',
        'queue' => 'default',
        'retry_after' => 90,
        'block_for' => 0,
        'after_commit' => false,
      ),
      'sqs' => 
      array (
        'driver' => 'sqs',
        'key' => '',
        'secret' => '',
        'prefix' => 'https://sqs.us-east-1.amazonaws.com/your-account-id',
        'queue' => 'default',
        'suffix' => NULL,
        'region' => 'us-east-1',
        'after_commit' => false,
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
        'queue' => 'default',
        'retry_after' => 90,
        'block_for' => NULL,
        'after_commit' => false,
      ),
    ),
    'failed' => 
    array (
      'driver' => 'database-uuids',
      'database' => 'pgsql',
      'table' => 'failed_jobs',
    ),
  ),
  'sanctum' => 
  array (
    'stateful' => 
    array (
      0 => 'localhost',
      1 => 'localhost:3000',
      2 => '127.0.0.1',
      3 => '127.0.0.1:8000',
      4 => '::1',
      5 => 'localhost',
    ),
    'guard' => 
    array (
      0 => 'web',
    ),
    'expiration' => NULL,
    'token_prefix' => '',
    'middleware' => 
    array (
      'verify_csrf_token' => 'App\\Http\\Middleware\\VerifyCsrfToken',
      'encrypt_cookies' => 'App\\Http\\Middleware\\EncryptCookies',
    ),
  ),
  'services' => 
  array (
    'mailgun' => 
    array (
      'domain' => NULL,
      'secret' => NULL,
      'endpoint' => 'api.mailgun.net',
      'scheme' => 'https',
    ),
    'postmark' => 
    array (
      'token' => NULL,
    ),
    'ses' => 
    array (
      'key' => '',
      'secret' => '',
      'region' => 'us-east-1',
    ),
    'recaptcha' => 
    array (
      'secret_key' => NULL,
      'site_key' => NULL,
    ),
    'rembg' => 
    array (
      'url' => 'http://172.16.0.247:5000/api',
    ),
  ),
  'session' => 
  array (
    'driver' => 'file',
    'lifetime' => '120',
    'expire_on_close' => false,
    'encrypt' => false,
    'files' => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\storage\\framework/sessions',
    'connection' => NULL,
    'table' => 'sessions',
    'store' => NULL,
    'lottery' => 
    array (
      0 => 2,
      1 => 100,
    ),
    'cookie' => 'laravel_session',
    'path' => '/',
    'domain' => NULL,
    'secure' => NULL,
    'http_only' => true,
    'same_site' => 'lax',
  ),
  'view' => 
  array (
    'paths' => 
    array (
      0 => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\resources\\views',
    ),
    'compiled' => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\storage\\framework\\views',
  ),
  'snappy' => 
  array (
    'pdf' => 
    array (
      'enabled' => true,
      'binary' => '/usr/local/bin/wkhtmltopdf',
      'timeout' => false,
      'options' => 
      array (
      ),
      'env' => 
      array (
      ),
    ),
    'image' => 
    array (
      'enabled' => true,
      'binary' => '/usr/local/bin/wkhtmltoimage',
      'timeout' => false,
      'options' => 
      array (
      ),
      'env' => 
      array (
      ),
    ),
  ),
  'reverb' => 
  array (
    'default' => 'reverb',
    'servers' => 
    array (
      'reverb' => 
      array (
        'host' => '0.0.0.0',
        'port' => 8080,
        'path' => '',
        'hostname' => NULL,
        'options' => 
        array (
          'tls' => 
          array (
          ),
        ),
        'max_request_size' => 10000,
        'scaling' => 
        array (
          'enabled' => false,
          'channel' => 'reverb',
          'server' => 
          array (
            'url' => NULL,
            'host' => '192.168.2.71',
            'port' => '6379',
            'username' => NULL,
            'password' => NULL,
            'database' => '0',
            'timeout' => 60,
          ),
        ),
        'pulse_ingest_interval' => 15,
        'telescope_ingest_interval' => 15,
      ),
    ),
    'apps' => 
    array (
      'provider' => 'config',
      'apps' => 
      array (
        0 => 
        array (
          'key' => NULL,
          'secret' => NULL,
          'app_id' => NULL,
          'options' => 
          array (
            'host' => NULL,
            'port' => 443,
            'scheme' => 'https',
            'useTLS' => true,
          ),
          'allowed_origins' => 
          array (
            0 => '*',
          ),
          'ping_interval' => 60,
          'activity_timeout' => 30,
          'max_message_size' => 10000,
        ),
      ),
    ),
  ),
  'excel' => 
  array (
    'exports' => 
    array (
      'chunk_size' => 1000,
      'pre_calculate_formulas' => false,
      'strict_null_comparison' => false,
      'csv' => 
      array (
        'delimiter' => ',',
        'enclosure' => '"',
        'line_ending' => '
',
        'use_bom' => false,
        'include_separator_line' => false,
        'excel_compatibility' => false,
        'output_encoding' => '',
        'test_auto_detect' => true,
      ),
      'properties' => 
      array (
        'creator' => '',
        'lastModifiedBy' => '',
        'title' => '',
        'description' => '',
        'subject' => '',
        'keywords' => '',
        'category' => '',
        'manager' => '',
        'company' => '',
      ),
    ),
    'imports' => 
    array (
      'read_only' => true,
      'ignore_empty' => false,
      'heading_row' => 
      array (
        'formatter' => 'slug',
      ),
      'csv' => 
      array (
        'delimiter' => NULL,
        'enclosure' => '"',
        'escape_character' => '\\',
        'contiguous' => false,
        'input_encoding' => 'UTF-8',
      ),
      'properties' => 
      array (
        'creator' => '',
        'lastModifiedBy' => '',
        'title' => '',
        'description' => '',
        'subject' => '',
        'keywords' => '',
        'category' => '',
        'manager' => '',
        'company' => '',
      ),
      'cells' => 
      array (
        'middleware' => 
        array (
        ),
      ),
    ),
    'extension_detector' => 
    array (
      'xlsx' => 'Xlsx',
      'xlsm' => 'Xlsx',
      'xltx' => 'Xlsx',
      'xltm' => 'Xlsx',
      'xls' => 'Xls',
      'xlt' => 'Xls',
      'ods' => 'Ods',
      'ots' => 'Ods',
      'slk' => 'Slk',
      'xml' => 'Xml',
      'gnumeric' => 'Gnumeric',
      'htm' => 'Html',
      'html' => 'Html',
      'csv' => 'Csv',
      'tsv' => 'Csv',
      'pdf' => 'Dompdf',
    ),
    'value_binder' => 
    array (
      'default' => 'Maatwebsite\\Excel\\DefaultValueBinder',
    ),
    'cache' => 
    array (
      'driver' => 'memory',
      'batch' => 
      array (
        'memory_limit' => 60000,
      ),
      'illuminate' => 
      array (
        'store' => NULL,
      ),
      'default_ttl' => 10800,
    ),
    'transactions' => 
    array (
      'handler' => 'db',
      'db' => 
      array (
        'connection' => NULL,
      ),
    ),
    'temporary_files' => 
    array (
      'local_path' => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev\\storage\\framework/cache/laravel-excel',
      'local_permissions' => 
      array (
      ),
      'remote_disk' => NULL,
      'remote_prefix' => NULL,
      'force_resync_remote' => NULL,
    ),
  ),
  'flare' => 
  array (
    'key' => NULL,
    'flare_middleware' => 
    array (
      0 => 'Spatie\\FlareClient\\FlareMiddleware\\RemoveRequestIp',
      1 => 'Spatie\\FlareClient\\FlareMiddleware\\AddGitInformation',
      2 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddNotifierName',
      3 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddEnvironmentInformation',
      4 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddExceptionInformation',
      5 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddDumps',
      'Spatie\\LaravelIgnition\\FlareMiddleware\\AddLogs' => 
      array (
        'maximum_number_of_collected_logs' => 200,
      ),
      'Spatie\\LaravelIgnition\\FlareMiddleware\\AddQueries' => 
      array (
        'maximum_number_of_collected_queries' => 200,
        'report_query_bindings' => true,
      ),
      'Spatie\\LaravelIgnition\\FlareMiddleware\\AddJobs' => 
      array (
        'max_chained_job_reporting_depth' => 5,
      ),
      6 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddContext',
      7 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddExceptionHandledStatus',
      'Spatie\\FlareClient\\FlareMiddleware\\CensorRequestBodyFields' => 
      array (
        'censor_fields' => 
        array (
          0 => 'password',
          1 => 'password_confirmation',
        ),
      ),
      'Spatie\\FlareClient\\FlareMiddleware\\CensorRequestHeaders' => 
      array (
        'headers' => 
        array (
          0 => 'API-KEY',
          1 => 'Authorization',
          2 => 'Cookie',
          3 => 'Set-Cookie',
          4 => 'X-CSRF-TOKEN',
          5 => 'X-XSRF-TOKEN',
        ),
      ),
    ),
    'send_logs_as_events' => true,
  ),
  'ignition' => 
  array (
    'editor' => 'phpstorm',
    'theme' => 'auto',
    'enable_share_button' => true,
    'register_commands' => false,
    'solution_providers' => 
    array (
      0 => 'Spatie\\Ignition\\Solutions\\SolutionProviders\\BadMethodCallSolutionProvider',
      1 => 'Spatie\\Ignition\\Solutions\\SolutionProviders\\MergeConflictSolutionProvider',
      2 => 'Spatie\\Ignition\\Solutions\\SolutionProviders\\UndefinedPropertySolutionProvider',
      3 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\IncorrectValetDbCredentialsSolutionProvider',
      4 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingAppKeySolutionProvider',
      5 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\DefaultDbNameSolutionProvider',
      6 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\TableNotFoundSolutionProvider',
      7 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingImportSolutionProvider',
      8 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\InvalidRouteActionSolutionProvider',
      9 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\ViewNotFoundSolutionProvider',
      10 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\RunningLaravelDuskInProductionProvider',
      11 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingColumnSolutionProvider',
      12 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\UnknownValidationSolutionProvider',
      13 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingMixManifestSolutionProvider',
      14 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingViteManifestSolutionProvider',
      15 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingLivewireComponentSolutionProvider',
      16 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\UndefinedViewVariableSolutionProvider',
      17 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\GenericLaravelExceptionSolutionProvider',
      18 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\OpenAiSolutionProvider',
      19 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\SailNetworkSolutionProvider',
      20 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\UnknownMysql8CollationSolutionProvider',
      21 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\UnknownMariadbCollationSolutionProvider',
    ),
    'ignored_solution_providers' => 
    array (
    ),
    'enable_runnable_solutions' => NULL,
    'remote_sites_path' => 'C:\\Users\\TIC-HP\\SSU\\SIGHOV2_dev',
    'local_sites_path' => '',
    'housekeeping_endpoint_prefix' => '_ignition',
    'settings_file_path' => '',
    'recorders' => 
    array (
      0 => 'Spatie\\LaravelIgnition\\Recorders\\DumpRecorder\\DumpRecorder',
      1 => 'Spatie\\LaravelIgnition\\Recorders\\JobRecorder\\JobRecorder',
      2 => 'Spatie\\LaravelIgnition\\Recorders\\LogRecorder\\LogRecorder',
      3 => 'Spatie\\LaravelIgnition\\Recorders\\QueryRecorder\\QueryRecorder',
    ),
    'open_ai_key' => NULL,
    'with_stack_frame_arguments' => true,
    'argument_reducers' => 
    array (
      0 => 'Spatie\\Backtrace\\Arguments\\Reducers\\BaseTypeArgumentReducer',
      1 => 'Spatie\\Backtrace\\Arguments\\Reducers\\ArrayArgumentReducer',
      2 => 'Spatie\\Backtrace\\Arguments\\Reducers\\StdClassArgumentReducer',
      3 => 'Spatie\\Backtrace\\Arguments\\Reducers\\EnumArgumentReducer',
      4 => 'Spatie\\Backtrace\\Arguments\\Reducers\\ClosureArgumentReducer',
      5 => 'Spatie\\Backtrace\\Arguments\\Reducers\\DateTimeArgumentReducer',
      6 => 'Spatie\\Backtrace\\Arguments\\Reducers\\DateTimeZoneArgumentReducer',
      7 => 'Spatie\\Backtrace\\Arguments\\Reducers\\SymphonyRequestArgumentReducer',
      8 => 'Spatie\\LaravelIgnition\\ArgumentReducers\\ModelArgumentReducer',
      9 => 'Spatie\\LaravelIgnition\\ArgumentReducers\\CollectionArgumentReducer',
      10 => 'Spatie\\Backtrace\\Arguments\\Reducers\\StringableArgumentReducer',
    ),
  ),
  'tinker' => 
  array (
    'commands' => 
    array (
    ),
    'alias' => 
    array (
    ),
    'dont_alias' => 
    array (
      0 => 'App\\Nova',
    ),
  ),
);
