<?php

namespace CoreBundle\Service;

use Symfony\Component\HttpFoundation\RequestStack;

class UtilsService
{
    private $requestStack;
    private $intranetNetworks = [];
    private $urlAlias ;

    public function setRequestStack(RequestStack $requestStack)
    {
        $this->requestStack = $requestStack;
    }

    public function setUrlAlias($urlAlias)
    {
        $this->urlAlias = $urlAlias;
    }

    public function setIntranetNetworks($networks = [])
    {
        $this->intranetNetworks = $networks;
    }

    public function requestFromIntranet()
    {
        $request = $this->requestStack->getCurrentRequest();
        $ip = $request->getClientIp();
        foreach ($this->intranetNetworks as $network) {
            if ($this->ipInRange($ip, $network)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if a given ip is in a network
     * Sacado de http://stackoverflow.com/a/26071962/128533.
     *
     * @param string $ip    IP to check in IPV4 format eg. 127.0.0.1
     * @param string $range IP/CIDR netmask eg. 127.0.0.0/24, also 127.0.0.1 is accepted and /32 assumed
     *
     * @return bool true if the ip is in this range / false if not
     */
    private function ipInRange($ip, $range)
    {
        if (strpos($range, '/') == false) {
            $range .= '/32';
        }
        // $range is in IP/CIDR format eg 127.0.0.1/24
        list($range, $netmask) = explode('/', $range, 2);
        $range_decimal = ip2long($range);
        $ip_decimal = ip2long($ip);
        $wildcard_decimal = pow(2, (32 - $netmask)) - 1;
        $netmask_decimal = ~$wildcard_decimal;

        return  ($ip_decimal & $netmask_decimal) == ($range_decimal & $netmask_decimal);
    }
    
    public function url()
    {
        if ($this->urlAlias == '') {
            return "/build";
        }
        
        return "/" . $this->urlAlias . "/build";
    }
}
