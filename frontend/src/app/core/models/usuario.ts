export type NombreRol =
  | 'admin'
  | 'jefe_departamento'
  | 'coordinador'
  | 'directiva'
  | 'docente'
  | 'editor';

export interface Rol {
  id: number;
  nombre: NombreRol;
  descripcion: string;
}

export interface Usuario {
  id: number;
  name: string;
  username: string;
  email: string;
  activo: boolean;
  rol?: Rol;
}

export interface RespuestaLogin {
  token: string;
  token_type: 'Bearer';
  expira_en: string;
  usuario: Usuario;
}
