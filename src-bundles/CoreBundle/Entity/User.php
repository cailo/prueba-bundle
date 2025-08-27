<?php

namespace CoreBundle\Entity;

use Hslavich\OneloginSamlBundle\Security\User\SamlUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\HttpFoundation\Session\Session;

class User implements UserInterface, SamlUserInterface
{
    protected $id;
    protected $legajo;
    protected $username;
    protected $fullName;
    protected $nombre;
    protected $apellido;
    protected $email;
    protected $admin = false;
    protected $webmail;
    protected $tourVisto = true; //TODO: el tour está desactivado por ahora...
    protected $roles;
    protected $accessTo = array();
    protected $bloques = array();
    protected $appLauncherData = '[]';
    protected $fotoUrl = null;

    protected $oldPassword;
    protected $newPassword;

    private $legajoField;
    private $uid;
    private $persona;

    public function __construct($username, $roles = array())
    {
        $this->username = $username;
        $this->roles = $roles;
    }

    public function getId()
    {
        return $this->id;
    }

    public function setLegajo($legajo)
    {
        $this->legajo = $legajo;
    }

    public function getLegajo()
    {
        return $this->legajo;
    }

    public function setFullName($fullName)
    {
        $this->fullName = $fullName;
    }

    public function getFullName()
    {
        return $this->fullName;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function getApellido()
    {
        return $this->apellido;
    }

    public function setApellido($apellido)
    {
        $this->apellido = $apellido;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getAccessTo()
    {
        return $this->accessTo;
    }

    public function setAccessTo($accessTo)
    {
        $this->accessTo = $accessTo;
    }

    public function hasAccessTo($accessTo)
    {
        return in_array($accessTo, $this->accessTo);
    }

    public function getBloques()
    {
        return $this->bloques;
    }

    public function setBloques($bloques)
    {
        $this->bloques = $bloques;
    }

    public function setAdmin($admin)
    {
        $this->admin = $admin;

        return $this;
    }

    public function isAdmin()
    {
        return $this->admin;
    }

    public function getWebmail()
    {
        return $this->webmail;
    }

    public function setWebmail($webmail)
    {
        $this->webmail = $webmail;
    }

    public function setRoles($roles)
    {
        $this->roles = $roles;

        return $this;
    }

    public function getRoles()
    {
        return $this->roles;
    }

    public function getPassword()
    {
    }

    public function getNewPassword()
    {
        return $this->newPassword;
    }

    public function getOldPassword()
    {
        return $this->oldPassword;
    }

    public function setNewPassword($new)
    {
        $this->newPassword = $new;
    }

    public function setOldPassword($old)
    {
        $this->oldPassword = $old;
    }

    public function getSalt()
    {
    }

    public function getUsername()
    {
        return $this->username;
    }

    public function getTourVisto()
    {
        return $this->tourVisto;
    }

    public function setTourVisto($tourVisto)
    {
        $this->tourVisto = $tourVisto;
    }

    public function __toString()
    {
        return (string) $this->username;
    }

    public function eraseCredentials()
    {
    }

    public function getAppLauncherData()
    {
        return  $this->appLauncherData;
    }

    public function setAppLauncherData($appLauncher)
    {
        $this->appLauncherData = $appLauncher;
    }

    public function setLegajoField($campo)
    {
        $this->legajoField = $campo;
    }

    public function setUid($uid)
    {
        $this->uid = $uid;
    }

    public function getUid()
    {
        return $this->uid;
    }

    public function setPersona($uidPersona)
    {
        $this->persona = $uidPersona;
    }

    public function getPersona()
    {
        return $this->persona;
    }

    public function getAplicacionesAccesibles()
    {
        $launcherData = \GuzzleHttp\json_decode($this->getAppLauncherData());
        $sistemas = array();
        if (isset($launcherData->aplicaciones)) {
            $id = 0;
            foreach ($launcherData->aplicaciones as $aplicacion) {
                $sistema = array();
                $sistema['id'] = $id;
                $sistema['url'] = $aplicacion->url;
                $sistema['nombre'] = $aplicacion->etiqueta;
                $sistema['descripcion'] = $aplicacion->descripcion;
                $sistema['icono'] = $aplicacion->icono_url;
                $sistema['menu'] = false;
                $sistema['activo'] = true;
                $sistema['intranet'] = false;
                $sistema['sso'] = true;
                $sistemas[] = $sistema;
                ++$id;
            }
        }

        return $sistemas;
    }

    public function setFotoUrl($url)
    {
        $this->fotoUrl = $url;
    }

    public function getFotoUrl()
    {
        return $this->fotoUrl;
    }

    /**
     * Dado el estado actual de la clase, retorna los atributos SAML (para poder persistirlos y "actualizar" la data que viene del IDP sin re-loguearse).
     *
     * @return array
     */
    public function getSamlAttributes()
    {
        $attributes = array();
        $attributes['cn'][0] = $this->getFullName();
        $attributes['mail'][0] = $this->getEmail();
        $attributes['jpegPhoto'][0] = $this->getFotoUrl();
        $attributes['givenName'][0] = $this->getNombre();
        $attributes['sn'][0] = $this->getApellido();
        $attributes['employeeNumber'][0] = $this->getLegajo();
        $attributes['appLauncherData'][0] = $this->getAppLauncherData();
        $attributes['accessTo'] = $this->getAccessTo();
        $attributes['uid'] = $this->getUid();

        return $attributes;
    }

    public function setSamlAttributes(array $attributes)
    {
        //La variable de sesion toma prioridad por sobre la info del token (esta mas actualizada)
        $session = new Session();
        $data = $session->get('huarpe_user_saml_attributes');
        if (isset($data)) {
            $attributes = $data;
        }

        $this->setFullName($attributes['cn'][0]);
        if (isset($attributes['mail'])) {
            $this->setEmail($attributes['mail'][0]);
        }
        // BC: arai-usuarios 3.0 incorpora "jpegPhotoUrl"
        if (isset($attributes['jpegPhotoUrl'])) {
            $this->setFotoUrl($attributes['jpegPhotoUrl'][0]);
        } elseif (isset($attributes['jpegPhoto'])) {
            $this->setFotoUrl($attributes['jpegPhoto'][0]);
        }
        $this->setNombre($attributes['givenName'][0]);
        $this->setApellido($attributes['sn'][0]);
        $this->setUid($attributes['uid'][0]);
        if (isset($attributes['idPersona'][0])) {
            $this->setPersona($attributes['idPersona'][0]);
        }
        if (isset($this->legajoField) && isset($attributes[$this->legajoField])) {
            $this->setLegajo($attributes[$this->legajoField][0]);
        } elseif (isset($attributes['employeeNumber'])) {
            $this->setLegajo($attributes['employeeNumber'][0]);
        }

        $accesTo = isset($attributes['accessTo']) ? $attributes['accessTo'] : array();
        $this->setAccessTo($accesTo);

        if (isset($attributes['appLauncherData'])) {
            $this->setAppLauncherData($attributes['appLauncherData'][0]);
        } else {
            //Si no viene via token SAML, se toma de la data general, para mostrar al menos el avatar y el logout
            $this->setAppLauncherData(json_encode(array(
                'usuario_id' => $this->getUsername(),
                'usuario_nombre' => $this->getFullName(),
                'usuario_foto' => $this->getFotoUrl(),
                'aplicaciones' => array(),
            )));
        }
    }
}
