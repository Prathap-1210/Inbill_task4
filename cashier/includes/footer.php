<?php
$relPath = $relPath ?? '';
$extraJs = $extraJs ?? [];
?>
	</div> <!-- .ib-content -->
	</main> <!-- .ib-main -->
	</div> <!-- .ib-dashboard -->

	<script src="<?php echo $relPath; ?>assets/js/theme.js"></script>
	<?php foreach($extraJs as $js) { echo "<script src=\"{$relPath}{$js}\"></script>\n"; } ?>
</body>
</html>
