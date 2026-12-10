<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * Debian security fixes section of the weekly watch (A-63-2). After #272 the cached apt layer kept a vulnerable package
 * and the image scan only went red on main after the merge; this section lists such a fix before the next merge.
 */
final readonly class ImageSecurityFixesSection
{
    private const string HEADING = "## 🛡️ Correctifs Debian de l'image\n\n";

    public function render(ImageSecurityFixesSource $source): string
    {
        $fixes = $source->missingFixes();
        if (null === $fixes) {
            return self::HEADING . "Scan de l'image indisponible cette semaine : voir le job « Generate stack versions report ». Aucune conclusion sur l'image de `main`.\n";
        }
        if ([] === $fixes) {
            return self::HEADING . "Aucun correctif Debian CRITICAL en attente : l'image de `main` porte tous les correctifs publiés.\n";
        }

        $rows = array_map(
            static fn (ImageVulnerability $fix): string => \sprintf('| `%s` | %s | %s | %s |', $fix->package, $fix->installedVersion, $fix->fixedVersion, $fix->id),
            $fixes,
        );

        return self::HEADING . \sprintf(
            "**%d correctif(s) Debian CRITICAL absent(s) de l'image de `main`.** Relever `APT_SECURITY_REFRESH` dans `docker/Dockerfile` (et ajouter le paquet à `--only-upgrade` s'il vient de l'image de base) avant la prochaine fusion : sinon le scan d'image passe au rouge sur `main` après la fusion.\n\n| Paquet | Installé | Corrigé dans | CVE |\n|---|---|---|---|\n%s\n",
            \count($fixes),
            implode("\n", $rows),
        );
    }
}
