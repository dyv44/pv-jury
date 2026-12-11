<?php
namespace web\init;

use nur\str;
use nur\v\base\RouteManager;
use nur\v\prefix;

/**
 * Gestionnaire de routes qui permet de servir l'application sous un sous-chemin,
 * e.g BASE_URL=https://serveur.univ.tld/pv-jury
 */
class SubpathRouteManager extends RouteManager {
  function resolvePage(?string $path) {
    if ($path === null) {
      # PHP_SELF contient le chemin de BASE_URL, que les routes ne connaissent pas
      $path = $_SERVER["PHP_SELF"];
      $base = prefix::get_base_url();
      if ($base && str::starts_with("$base/", $path)) $path = substr($path, strlen($base));
    }
    return parent::resolvePage($path);
  }

  function getPath($page): string {
    # computePackagePath() ajoute un "/" initial même si le préfixe de la route est vide, et l'url devient absolue depuis la racine du serveur
    $path = parent::getPath($page);
    str::del_prefix($path, "/");
    return $path;
  }
}
