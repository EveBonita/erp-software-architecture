export default function Alert({type='success',children,onClose}){return <div className={`alert ${type}`} role="alert"><span>{children}</span>{onClose&&<button onClick={onClose}>×</button>}</div>}
