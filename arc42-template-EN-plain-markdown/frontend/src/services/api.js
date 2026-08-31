const API_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000';

async function request(path, options = {}) {
  const response = await fetch(`${API_URL}${path}`, { headers:{'Content-Type':'application/json',...(options.headers||{})}, ...options });
  const body = await response.json().catch(()=>({success:false,message:'Respuesta inválida del servidor.'}));
  if (!response.ok) throw new Error(body.message || 'No fue posible completar la solicitud.');
  return body;
}
export const api = {
  dashboard:()=>request('/api/dashboard'),
  proveedores:(params={})=>request(`/api/proveedores?${new URLSearchParams(params)}`),
  crearProveedor:(data)=>request('/api/proveedores',{method:'POST',body:JSON.stringify(data)}),
  productos:()=>request('/api/productos'),
  crearProducto:(data)=>request('/api/productos',{method:'POST',body:JSON.stringify(data)})
};
