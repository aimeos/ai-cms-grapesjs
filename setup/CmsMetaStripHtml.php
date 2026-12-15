<?php

/**
 * @license LGPLv3, https://opensource.org/licenses/LGPL-3.0
 * @copyright Aimeos (aimeos.org), 2026
 */


namespace Aimeos\Upscheme\Task;


class CmsMetaStripHtml extends Base
{
	public function after() : array
	{
		return ['Text'];
	}


	public function up()
	{
		$db = $this->db( 'db-text' );

		if( !$db->hasTable( 'mshop_text' ) ) {
			return;
		}

		$this->info( 'Remove HTML from cms meta texts', 'vv' );

		$db2 = $this->db( 'db-text', true );

		$result = $db->stmt()->select( 'id', 'content' )->from( 'mshop_text' )
			->where( $db->qi( 'domain' ) . ' = \'cms\' AND ' . $db->qi( 'type' ) . ' LIKE \'meta-%\' AND ' . $db->qi( 'content' ) . ' LIKE \'%<%\'' )
			->executeQuery();

		while( $row = $result->fetchAssociative() )
		{
			$content = trim( strip_tags( (string) $row['content'] ) );

			if( $content !== $row['content'] ) {
				$db2->update( 'mshop_text', ['content' => $content], ['id' => $row['id']] );
			}
		}

		$db2->close();
	}
}
