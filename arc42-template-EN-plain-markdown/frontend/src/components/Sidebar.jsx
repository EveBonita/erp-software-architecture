import { NavLink } from 'react-router-dom';
import { LayoutDashboard, ShoppingCart, Package, Truck, ClipboardList, Boxes, Settings, X } from 'lucide-react';

const links = [
  {to:'/dashboard',label:'Dashboard',icon:LayoutDashboard},
  {to:'/compras',label:'Compras',icon:ShoppingCart,disabled:true},
  {to:'/productos',label:'Productos',icon:Package},
  {to:'/proveedores',label:'Proveedores',icon:Truck},
  {to:'/ordenes',label:'Órdenes de compra',icon:ClipboardList,disabled:true},
  {to:'/inventario',label:'Inventario',icon:Boxes,disabled:true},
];
export default function Sidebar({open,onClose}){
 return <aside className={`sidebar ${open?'sidebar-open':''}`}>
   <div className="brand"><div className="brand-mark">E</div><div><strong>ERP UMB</strong><span>Gestión empresarial</span></div><button className="mobile-close" onClick={onClose}><X size={18}/></button></div>
   <nav>{links.map(({to,label,icon:Icon,disabled})=> disabled ? <div className="nav-item disabled" key={label}><Icon size={19}/><span>{label}</span><small>Próximamente</small></div> : <NavLink key={label} to={to} className={({isActive})=>`nav-item ${isActive?'active':''}`} onClick={onClose}><Icon size={19}/><span>{label}</span></NavLink>)}</nav>
   <div className="sidebar-bottom"><div className="nav-item disabled"><Settings size={19}/><span>Configuración</span></div></div>
 </aside>
}
