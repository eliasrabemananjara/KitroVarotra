<?php
class UploadController
{
    private const MAX_IMAGE_SIZE = 5242880;

    public static function storeProductImage(?array $file): ?string
    {
        if ($file === null || !isset($file['error'])) {
            return null;
        }

        $uploadError = (int) $file['error'];
        if ($uploadError === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($uploadError !== UPLOAD_ERR_OK) {
            throw new RuntimeException(self::uploadErrorMessage($uploadError));
        }

        $temporaryPath = $file['tmp_name'] ?? null;
        if (!is_string($temporaryPath) || !is_uploaded_file($temporaryPath)) {
            throw new InvalidArgumentException('Le fichier envoyé est invalide.');
        }

        $fileSize = filesize($temporaryPath);
        if ($fileSize === false || $fileSize > self::MAX_IMAGE_SIZE) {
            throw new InvalidArgumentException('L’image ne doit pas dépasser 5 Mo.');
        }

        $image = getimagesize($temporaryPath);
        $extensionsByMimeType = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];
        $mimeType = is_array($image) ? ($image['mime'] ?? '') : '';
        if (!isset($extensionsByMimeType[$mimeType])) {
            throw new InvalidArgumentException('Format non accepté. Utilisez une image JPEG, PNG ou WebP.');
        }

        $uploadDirectory = __DIR__ . '/../../public/assets';
        if (
            !is_dir($uploadDirectory)
            && !mkdir($uploadDirectory, 0755, true)
            && !is_dir($uploadDirectory)
        ) {
            throw new RuntimeException('Impossible de préparer le dossier des images.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extensionsByMimeType[$mimeType];
        if (!move_uploaded_file($temporaryPath, $uploadDirectory . '/' . $filename)) {
            throw new RuntimeException('Impossible d’enregistrer l’image téléversée.');
        }

        return $filename;
    }

    private static function uploadErrorMessage(int $error): string
    {
        switch ($error) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return 'L’image dépasse la taille maximale autorisée par le serveur.';
            case UPLOAD_ERR_PARTIAL:
                return 'L’envoi de l’image est incomplet. Veuillez réessayer.';
            case UPLOAD_ERR_NO_TMP_DIR:
                return 'Le dossier temporaire des envois est indisponible.';
            case UPLOAD_ERR_CANT_WRITE:
                return 'Le serveur n’a pas pu écrire l’image sur le disque.';
            case UPLOAD_ERR_EXTENSION:
                return 'Une extension PHP a interrompu l’envoi de l’image.';
            default:
                return 'L’envoi de l’image a échoué.';
        }
    }
}
