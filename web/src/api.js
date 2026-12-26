// Única puerta de la interfaz hacia el API. Si el API rechaza algo, lanza un Error con su mensaje.
async function pedir(ruta, datos) {
  let respuesta;
  try {
    respuesta = await fetch(`/api/creditos${ruta}`, datos && {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(datos),
    });
  } catch {
    throw new Error('No hay conexión con el servidor.');
  }
  const cuerpo = await respuesta.json().catch(() => null);
  if (!respuesta.ok || cuerpo === null) {
    // Laravel envía los errores de validación en "errors", uno o más por campo.
    const errores = cuerpo?.errors && Object.values(cuerpo.errors).flat().join(' ');
    throw new Error(errores || cuerpo?.message || 'El servidor no respondió bien. Intenta de nuevo.');
  }
  return cuerpo;
}

export const listarCreditos = (cedula) => pedir(`?cedula=${encodeURIComponent(cedula)}`);
export const listarActivos = (cedula) => pedir(`?activos=1&cedula=${encodeURIComponent(cedula)}`);
export const verCredito = (id) => pedir(`/${encodeURIComponent(id)}`);
export const crearCredito = (datos) => pedir('', datos);
export const registrarPago = (id, datos) => pedir(`/${id}/pagos`, datos);
