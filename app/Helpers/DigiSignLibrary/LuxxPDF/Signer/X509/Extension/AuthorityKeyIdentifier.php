<?php
/**
 * This file is part of the LuxxPDF-Signer Component
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 * @version    $Id$
 */

use LuxxPDF_Signer_X509_Extension_Extension as Extension;
use LuxxPDF_Signer_Asn1_DistinguishedName as DistinguishedName;

/**
 * Class representing the X509 Authority key identifier extension.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_X509_Extension_AuthorityKeyIdentifier extends Extension
{
    /**
     * Extension OID.
     *
     * @var string
     */
    const OID = '2.5.29.35';

    /**
     * Get the key identifier.
     *
     * @param bool $hex Whether the return value should be hex encoded or not.
     * @return false|string
     * @throws LuxxPDF_Signer_Asn1_Exception
     */
    public function getKeyIdentifier($hex = true)
    {
        $value = $this->getExtensionValue();
        $keyIdentifier = $value->getChild(0);
        if ($keyIdentifier->getIdent() === LuxxPDF_Signer_Asn1_Element::TAG_CLASS_CONTEXT_SPECIFIC) {
            return $hex
                ? LuxxPDF_Core_Type_HexString::str2hex($keyIdentifier->getValue())
                : $keyIdentifier->getValue();
        }

        return false;
    }

    /**
     * Get authority certificate serial number.
     *
     * @param bool $hex Whether the return value should be hex encoded or not.
     * @return false|string
     * @throws LuxxPDF_Signer_Asn1_Exception
     */
    public function getAuthorityCertificateSerialNumber($hex = true)
    {
        $value = $this->getExtensionValue();
        foreach ($value->getChildren() as $child) {
            if ($child->getIdent() === (LuxxPDF_Signer_Asn1_Element::TAG_CLASS_CONTEXT_SPECIFIC | "\x02")) {
                return $hex
                    ? LuxxPDF_Core_Type_HexString::str2hex($child->getValue())
                    : $child->getValue();
            }
        }

        return false;
    }

    /**
     * Get authority certificate issuer name.
     *
     * @return false|string
     * @throws LuxxPDF_Signer_Asn1_Exception
     */
    public function getAuthorityCertificateIssuer()
    {
        $value = $this->getExtensionValue();
        foreach ($value->getChildren() as $child) {
            $ident = LuxxPDF_Signer_Asn1_Element::TAG_CLASS_CONTEXT_SPECIFIC | "\x01";
            if (($child->getIdent() & $ident) === $ident) {
                $name = $child->getChild(0);
                $ident = LuxxPDF_Signer_Asn1_Element::TAG_CLASS_CONTEXT_SPECIFIC | "\x04";
                if (($name->getIdent() & $ident) === $ident) {
                    return DistinguishedName::getAsString($name->getChild(0));
                }
            }
        }

        return false;
    }
}