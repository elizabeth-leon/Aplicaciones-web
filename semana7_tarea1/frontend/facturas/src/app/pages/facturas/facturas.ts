import { CommonModule } from '@angular/common';
import { ChangeDetectorRef, Component, OnInit } from '@angular/core';
import { Facturas as FacturasService } from '../../services/facturas';
import { FacturaResumen } from '../../interfaces/factura-resumen';
import { FacturaCompleta } from '../../interfaces/factura-completa';
import { Empresa } from '../../interfaces/empresa';
import { DetalleFactura } from '../../interfaces/detalle-factura';
import jsPDF from 'jspdf';

@Component({
  selector: 'app-facturas',
  imports: [CommonModule],
  templateUrl: './facturas.html',
  styleUrl: './facturas.css'
})
export class Facturas implements OnInit {
  facturas: FacturaResumen[] = [];
  empresas: Empresa[] = [];
  seleccionada: FacturaCompleta | null = null;
  empresaSeleccionada: Empresa | undefined;
  cargando = false;
  error = '';

  constructor(private readonly servicio: FacturasService, private readonly cdr: ChangeDetectorRef) {}

  ngOnInit(): void {
    this.servicio.listarFacturas().subscribe({
      next: datos => { this.facturas = datos; this.cdr.detectChanges(); },
      error: () => { this.error = 'No se pudieron consultar las facturas. Revisa MAMP y la conexión con PHP.'; this.cdr.detectChanges(); }
    });
    this.servicio.listarEmpresas().subscribe({
      next: datos => { this.empresas = datos; this.cdr.detectChanges(); },
      error: () => { this.error = 'No se pudo consultar la información de la empresa.'; this.cdr.detectChanges(); }
    });
  }

  verFactura(id: number, descargar = false): void {
    this.cargando = true;
    this.error = '';
    this.servicio.obtenerFactura(id).subscribe({
      next: factura => {
        this.seleccionada = factura;
        this.empresaSeleccionada = this.empresas.find(e => Number(e.id_empresa) === Number(factura.id_empresa));
        this.cargando = false;
        this.cdr.detectChanges();
        if (descargar) this.generarPDF(factura, this.empresaSeleccionada);
      },
      error: () => {
        this.error = 'No se pudo obtener el detalle de esta factura.';
        this.cargando = false;
        this.cdr.detectChanges();
      }
    });
  }

  descargarPDF(id: number): void { this.verFactura(id, true); }
  imprimir(): void { if (this.seleccionada) window.print(); }
  dinero(valor: string | number | null | undefined): string { return '$' + Number(valor ?? 0).toFixed(2); }
  fecha(valor: string): string {
    if (!valor) return '';
    const [a, m, d] = valor.substring(0, 10).split('-');
    return `${d}/${m}/${a}`;
  }
  ambiente(empresa?: Empresa): string { return empresa?.ambiente === '2' ? 'PRODUCCIÓN' : 'PRUEBAS'; }
  porcentajeIVA(f: FacturaCompleta): number {
    return Number(f.detalles.find(d => Number(d.porcentaje_iva) > 0)?.porcentaje_iva ?? 0);
  }

  codigo(id: number): string { return String(id).padStart(3, '0'); }
  numero(valor: string | number): number { return Number(valor); }

  // Generación real del reporte con JavaScript (TypeScript) y jsPDF, no se genera en PHP.
  generarPDF(f: FacturaCompleta, empresa?: Empresa): void {
    const pdf = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
    const left = 12, right = 198, width = right - left;
    let y = 12;
    const money = (v: string | number | null | undefined) => this.dinero(v);
    const black = (): void => { pdf.setTextColor(25, 25, 25); pdf.setDrawColor(40, 40, 40); };
    const texto = (value: string, x: number, yy: number, size = 8, bold = false, align: 'left' | 'center' | 'right' = 'left'): void => {
      black(); pdf.setFont('helvetica', bold ? 'bold' : 'normal'); pdf.setFontSize(size);
      pdf.text(String(value ?? ''), x, yy, { align });
    };
    const línea = (x1: number, yy: number, x2: number): void => { black(); pdf.setLineWidth(.22); pdf.line(x1, yy, x2, yy); };
    const recuadro = (x: number, yy: number, w: number, h: number): void => { black(); pdf.setLineWidth(.25); pdf.rect(x, yy, w, h); };
    const ajustado = (valor: string, anchoMax: number, size = 8): string[] => {
      pdf.setFont('helvetica', 'normal'); pdf.setFontSize(size);
      return pdf.splitTextToSize(String(valor ?? ''), anchoMax);
    };
    const pareja = (etiqueta: string, valor: string, x: number, yy: number, offset = 32): void => {
      texto(etiqueta, x, yy, 7.5, true);
      const linea = ajustado(valor, 73 - offset, 7.5);
      texto(linea[0] ?? '', x + offset, yy, 7.5);
    };

    // Encabezado inspirado en la organización de una factura electrónica ecuatoriana.
    // Identidad propia TECNO STORE; sin copiar el logotipo de Fybeca.
    pdf.setFont('helvetica', 'bold');
    pdf.setTextColor(18, 57, 87);
    pdf.setFontSize(24);
    pdf.text('TECNO STORE', left + 2, y + 14);
    pdf.setFillColor(211, 38, 49); pdf.rect(left + 2, y + 17, 42, 1.9, 'F');
    pdf.setFillColor(18, 57, 87); pdf.rect(left + 45, y + 17, 39, 1.9, 'F');
    texto('TECNOLOGÍA Y SERVICIOS', left + 2, y + 23, 8, true);

    recuadro(left, y + 31, 91, 47);
    texto(f.empresa || f.nombre_comercial, left + 3, y + 37, 9, true);
    pareja('Dirección:', f.direccion_matriz || '', left + 3, y + 43, 19);
    pareja('Teléfono:', empresa?.telefono || 'No registrado', left + 3, y + 51, 19);
    pareja('Correo:', empresa?.correo || 'No registrado', left + 3, y + 59, 19);
    pareja('Contabilidad:', empresa?.obligado_contabilidad || 'No registrado', left + 3, y + 67, 24);

    recuadro(left + 96, y, 90, 78);
    texto('R.U.C.:', left + 100, y + 8, 8, true);
    texto(f.ruc, left + 125, y + 8, 9);
    texto('FACTURA', left + 141, y + 17, 15, true, 'center');
    pareja('No.:', f.numero_factura, left + 100, y + 25, 25);
    pareja('Ambiente:', this.ambiente(empresa), left + 100, y + 33, 25);
    pareja('Emisión:', empresa?.tipo_emision || 'NORMAL', left + 100, y + 41, 25);
    pareja('Fecha:', this.fecha(f.fecha_emision), left + 100, y + 49, 25);
    // La base reconstruida no contiene autorizaciones reales: nunca generar claves falsas.
    texto('NÚMERO DE AUTORIZACIÓN', left + 100, y + 58, 7.2, true);
    texto(f.numero_autorizacion || 'No registrado', left + 100, y + 64, 7.1);
    texto('CLAVE DE ACCESO', left + 100, y + 71, 7.2, true);
    // Solo se dibuja si existe un valor real en la base de datos.
    if (f.clave_acceso) {
      const clave = String(f.clave_acceso);
      texto(clave.length > 42 ? clave.slice(0, 42) : clave, left + 139, y + 71, 6.2);
    } else {
      texto('No registrada', left + 139, y + 71, 7);
    }

    y += 84;
    recuadro(left, y, width, 20);
    texto('Razón social / Nombres y apellidos:', left + 3, y + 6, 7.8, true);
    texto(f.cliente, left + 60, y + 6, 8);
    texto('Identificación:', left + 124, y + 6, 7.8, true);
    texto(f.identificacion, left + 152, y + 6, 8);
    línea(left, y + 9, right);
    pareja('Fecha emisión:', this.fecha(f.fecha_emision), left + 3, y + 15.5, 28);
    pareja('Dirección:', f.direccion_cliente || 'No registrada', left + 73, y + 15.5, 21);
    y += 26;

    // Tabla del detalle: obtiene cada fila del backend, sin datos escritos a mano.
    const cols = [12, 31, 46, 60, 119, 143, 161, 179, 198];
    const headers = ['Cód.', 'Aux.', 'Cant.', 'Descripción', 'P. unitario', 'Descuento', 'IVA', 'P. total'];
    const encabezadoTabla = (): void => {
      pdf.setFillColor(235, 235, 235); pdf.rect(left, y, width, 9, 'F'); recuadro(left, y, width, 9);
      for (const x of cols.slice(1,-1)) { black(); pdf.line(x, y, x, y + 9); }
      headers.forEach((h, i) => texto(h, (cols[i] + cols[i + 1]) / 2, y + 5.5, 7.1, true, 'center'));
      y += 9;
    };
    encabezadoTabla();
    f.detalles.forEach((d: DetalleFactura) => {
      const desc = ajustado(d.descripcion, cols[4] - cols[3] - 3, 7.6);
      const h = Math.max(9, desc.length * 4 + 4);
      if (y + h > 220) { pdf.addPage(); y = 14; encabezadoTabla(); }
      recuadro(left, y, width, h);
      for (const x of cols.slice(1,-1)) { black(); pdf.line(x, y, x, y + h); }
      const values = [
        'P' + String(d.id_producto).padStart(3,'0'),
        '-',
        String(Number(d.cantidad)),
        '',
        money(d.precio_unitario), money(d.descuento),
        Number(d.porcentaje_iva).toFixed(0) + '%',
        money(d.subtotal)
      ];
      values.forEach((v,i) => { if (i !== 3) texto(v, (cols[i]+cols[i+1])/2, y+5.5, 7.4, false, 'center'); });
      desc.forEach((dline: string, i: number) => texto(dline, cols[3] + 2, y + 5 + i*4, 7.6));
      y += h;
    });
    y += 7;
    if (y > 218) { pdf.addPage(); y = 15; }

    // Recuadro inferior izquierdo, según la distribución de la factura de referencia.
    const ix = left, iw = 93, tx = left + 98, tw = 88;
    const inicioAbajo = y;
    recuadro(ix, inicioAbajo, iw, 37);
    pdf.setFillColor(235,235,235); pdf.rect(ix, inicioAbajo, iw, 8, 'F'); recuadro(ix,inicioAbajo,iw,8);
    texto('INFORMACIÓN ADICIONAL', ix + 3, inicioAbajo + 5.5, 8, true);
    texto('Dirección:', ix + 3, inicioAbajo + 15, 7.4, true);
    ajustado(f.direccion_cliente || 'No registrada', 62, 7.3).slice(0,2).forEach((t: string, i: number) => texto(t, ix + 26, inicioAbajo + 15 + i*3.8, 7.3));
    texto('Correo:', ix + 3, inicioAbajo + 28, 7.4, true);
    texto(f.correo_cliente || 'No registrado', ix + 26, inicioAbajo + 28, 7.3);

    const pct = this.porcentajeIVA(f);
    const totales: [string, string][] = [
      [`SUBTOTAL ${pct}%`, money(f.subtotal_gravado)],
      ['SUBTOTAL 0%', money(f.subtotal_0)],
      ['SUBTOTAL SIN IMPUESTOS', money(f.subtotal)],
      ['TOTAL DESCUENTO', money(f.descuento)],
      [`IVA ${pct}%`, money(f.iva)],
      ['PROPINA', money(f.propina)],
      ['VALOR TOTAL', money(f.total)]
    ];
    let ty = inicioAbajo;
    totales.forEach(([etiqueta, valor], i) => {
      const ultimo = i === totales.length - 1;
      if (ultimo) { pdf.setFillColor(228,228,228); pdf.rect(tx,ty,tw,8.5,'F'); }
      recuadro(tx, ty, tw, ultimo ? 8.5 : 7.5);
      black(); pdf.line(tx + 63, ty, tx + 63, ty + (ultimo ? 8.5 : 7.5));
      texto(etiqueta, tx + 2.5, ty + 5.2, ultimo ? 9 : 7.5, ultimo);
      texto(valor, tx + tw - 2, ty + 5.2, ultimo ? 10 : 8, ultimo, 'right');
      ty += ultimo ? 8.5 : 7.5;
    });
    const py = inicioAbajo + 43;
    recuadro(ix, py, iw, 8);
    pdf.setFillColor(235,235,235);pdf.rect(ix,py,iw,8,'F');recuadro(ix,py,iw,8);
    texto('FORMA DE PAGO', ix + 3, py + 5.4, 8, true);
    const pagos = f.pagos.length ? f.pagos : [];
    let pagoY = py + 8;
    if (!pagos.length) { recuadro(ix,pagoY,iw,10);texto('No registrada',ix+3,pagoY+6.5,7.5); }
    pagos.forEach(p => {
      recuadro(ix,pagoY,iw,10);
      texto(ajustado(p.forma_pago, 52, 7.2)[0],ix+2,pagoY+6.2,7.2);
      texto(money(p.valor),ix+66,pagoY+6.2,7.3,false,'right');
      texto(`${p.plazo} ${p.unidad_tiempo}`,ix+iw-2,pagoY+6.2,7.1,false,'right');
      pagoY += 10;
    });
    // No agregar lema, pie de página, sello de autorización ni elementos ficticios.
    pdf.save(`Factura-${f.numero_factura}.pdf`);
  }
}
