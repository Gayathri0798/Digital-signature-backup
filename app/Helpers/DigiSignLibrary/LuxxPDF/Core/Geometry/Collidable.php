<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Geometry
 * 
 * @version    $Id: Collidable.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Interface to check for collisions between geometries
 *
 * 
 * 
 * 
 * @subpackage Geometry
 * 
 */
interface LuxxPDF_Core_Geometry_Collidable
{
    /**
     * Checks if this geometry collides with another geometry.
     *
     * @param LuxxPDF_Core_Geometry_Collidable $geometry
     * @return bool
     */
    public function collides(LuxxPDF_Core_Geometry_Collidable $geometry);
}