<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Group;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sección 1: Servidores
        $servidores = Department::create([
            'name' => 'Servidores',
            'ip_range_start' => '10.41.1.1',
            'ip_range_end' => '10.41.1.9',
        ]);

        Group::create([
            'name' => 'ssf server',
            'department_id' => $servidores->id,
        ]);

        // Sección 2: Oficina de sistemas y tecnología de la información
        $sistemas = Department::create([
            'name' => 'Oficina de sistemas y tecnología de la información',
            'ip_range_start' => '10.41.1.10',
            'ip_range_end' => '10.41.1.25',
        ]);
        Group::create([
            'name' => 'ssf info',
            'department_id' => $sistemas->id,
        ]);

        // Sección 3: Despacho
        $despacho = Department::create([
            'name' => 'Despacho',
            'ip_range_start' => '10.41.1.26',
            'ip_range_end' => '10.41.1.66',
        ]);
        Group::create([
            'name' => 'ssf desp',
            'department_id' => $despacho->id,
        ]);

        // Sección 4: Dirección General
        $direccion = Department::create([
            'name' => 'Dirección General',
            'ip_range_start' => '10.41.1.67',
            'ip_range_end' => '10.41.1.73',
        ]);
        Group::create([
            'name' => 'ssf dir',
            'department_id' => $direccion->id,
        ]);

        // Sección 5: Oficina de gestión administrativa y finanzas
        $admin = Department::create([
            'name' => 'Oficina de gestión administrativa y finanzas',
            'ip_range_start' => '10.41.1.74',
            'ip_range_end' => '10.41.1.144',
        ]);
        Group::create([
            'name' => 'ssf admin',
            'department_id' => $admin->id,
        ]);

        // Sección 6: Oficina de asesoría jurídica
        $juridica = Department::create([
            'name' => 'Oficina de asesoría jurídica',
            'ip_range_start' => '10.41.1.145',
            'ip_range_end' => '10.41.1.150',
        ]);
        Group::create([
            'name' => 'ssf consul',
            'department_id' => $juridica->id,
        ]);

        // Sección 7: Oficina de comunicación y relaciones institucionales
        $comunicacion = Department::create([
            'name' => 'Oficina de comunicación y relaciones institucionales',
            'ip_range_start' => '10.41.1.151',
            'ip_range_end' => '10.41.1.156',
        ]);
        Group::create([
            'name' => 'ssf comuni',
            'department_id' => $comunicacion->id,
        ]);

        // Sección 8: Oficina de recursos humanos (MODIFICADO: +10 IPs)
        $rrhh = Department::create([
            'name' => 'Oficina de recursos humanos',
            'ip_range_start' => '10.41.1.157',
            'ip_range_end' => '10.41.2.21', // Cambiado de 10.41.2.11 a 10.41.2.21 (+10 IPs)
        ]);
        Group::create([
            'name' => 'ssf rrhh',
            'department_id' => $rrhh->id,
        ]);

        // Sección 9: Oficina de planificación, control de gestión y organización (AJUSTADO)
        $planificacion = Department::create([
            'name' => 'Oficina de planificación, control de gestión y organización',
            'ip_range_start' => '10.41.2.22', // Cambiado de 10.41.2.12 a 10.41.2.22
            'ip_range_end' => '10.41.2.32',   // Cambiado de 10.41.2.22 a 10.41.2.32
        ]);
        Group::create([
            'name' => 'ssf planif',
            'department_id' => $planificacion->id,
        ]);

        // Sección 10: Oficina de investigación y educación (AJUSTADO)
        $investigacion = Department::create([
            'name' => 'Oficina de investigación y educación',
            'ip_range_start' => '10.41.2.33', // Cambiado de 10.41.2.23 a 10.41.2.33
            'ip_range_end' => '10.41.2.43',   // Cambiado de 10.41.2.33 a 10.41.2.43
        ]);
        Group::create([
            'name' => 'ssf drieo',
            'department_id' => $investigacion->id,
        ]);

        // Sección 11: Oficina de inspección de salud (AJUSTADO)
        $inspec = Department::create([
            'name' => 'Oficina de inspección de salud',
            'ip_range_start' => '10.41.2.44', // Cambiado de 10.41.2.34 a 10.41.2.44
            'ip_range_end' => '10.41.2.49',   // Cambiado de 10.41.2.39 a 10.41.2.49
        ]);
        Group::create([
            'name' => 'ssf inspec',
            'department_id' => $inspec->id,
        ]);

        // Sección 12: Dirección de promoción y participación popular en salud (MODIFICADO: +10 IPs)
        $promo = Department::create([
            'name' => 'Dirección de promoción y participación popular en salud',
            'ip_range_start' => '10.41.2.50', // Cambiado de 10.41.2.40 a 10.41.2.50
            'ip_range_end' => '10.41.2.63',   // Cambiado de 10.41.2.43 a 10.41.2.63 (+10 IPs)
        ]);
        Group::create([
            'name' => 'ssf promo',
            'department_id' => $promo->id,
        ]);

        // Sección 13: Dirección de salud colectiva (MODIFICADO: +10 IPs)
        $colect = Department::create([
            'name' => 'Dirección de salud colectiva',
            'ip_range_start' => '10.41.2.64', // Cambiado de 10.41.2.44 a 10.41.2.64
            'ip_range_end' => '10.41.2.115',  // Cambiado de 10.41.2.85 a 10.41.2.115 (+10 IPs)
        ]);
        Group::create([
            'name' => 'ssf colect',
            'department_id' => $colect->id,
        ]);

        // Sección 14: Dirección de servicios de salud (AJUSTADO)
        $servs = Department::create([
            'name' => 'Dirección de servicios de salud',
            'ip_range_start' => '10.41.2.116', // Cambiado de 10.41.2.86 a 10.41.2.116
            'ip_range_end' => '10.41.2.131',   // Cambiado de 10.41.2.101 a 10.41.2.131
        ]);
        Group::create([
            'name' => 'ssf servs',
            'department_id' => $servs->id,
        ]);

        // Sección 15: Dirección de recursos para la salud (AJUSTADO)
        $mant = Department::create([
            'name' => 'Dirección de recursos para la salud',
            'ip_range_start' => '10.41.2.132', // Cambiado de 10.41.2.102 a 10.41.2.132
            'ip_range_end' => '10.41.2.142',   // Cambiado de 10.41.2.112 a 10.41.2.142
        ]);
        Group::create([
            'name' => 'ssf mant',
            'department_id' => $mant->id,
        ]);

        // Sección 16: Invitados (AJUSTADO)
        $guest = Department::create([
            'name' => 'Invitados',
            'ip_range_start' => '10.41.2.143', // Cambiado de 10.41.2.113 a 10.41.2.143
            'ip_range_end' => '10.41.2.255',
        ]);
        Group::create([
            'name' => 'ssf guest',
            'department_id' => $guest->id,
        ]);
    }
}
