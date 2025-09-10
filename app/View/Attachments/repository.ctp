<h3><?php echo __('Historial de Documentos'); ?></h3>

<!-- 🔹 Mostrar Nombre de la Región y Período -->
<?php if (!empty($selectedRegion)): ?>
    <h4><?php echo __('') . h($regions[$selectedRegion]) . ' - ' . __('Período ') . h($period); ?></h4>
<?php endif; ?>

<!-- Selector de Región -->
<?php echo $this->Form->create('Data', array('role' => 'form')); ?>
<div class="form-group">
    <label for="region"><?php echo __('Seleccione una Región:'); ?></label>
    <?php echo $this->Form->input('region_id', array(
        'type' => 'select',
        'options' => $regions,
        'class' => 'form-control',
        'empty' => __('Seleccione una Región ...'),
        'label' => false,
        'default' => $selectedRegion
    )); ?>
</div>


<!-- Tabla de Documentos -->
<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th><?php echo __('Número'); ?></th>
            <th><?php echo __('Nombre'); ?></th>
            <th><?php echo __('Descripción'); ?></th>
            <th><?php echo __('Período'); ?></th> <!-- 🔹 Nueva columna Período -->
            <th><?php echo __('Acciones'); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($documents)): ?>
            <?php foreach ($documents as $index => $attachment): ?>
                <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td><?php echo h($attachment['Attachment']['name']); ?></td>
                    <td><?php echo h($attachment['Attachment']['description']); ?></td>
                    <td><?php echo h($attachment['Attachment']['reporting_period']); ?></td> <!-- 🔹 Nueva columna Período -->
                    <td class="actions">
                        <?php
                        /*echo $this->Html->link(
                                                 __('View'),
                                                 array('action' => 'view', $attachment['Attachment']['id']),
                                                 array('class' => 'btn btn-primary')
                                             );
                                             echo ' ';
                                             echo $this->Html->link(
                                                 __('Edit'),
                                                 array('action' => 'edit', $attachment['Attachment']['id']),
                                                 array('class' => 'btn btn-warning')
                                             );
                                             echo ' ';*/
                        echo $this->Form->postLink(
                            __('Eliminar'),
                            array('action' => 'delete', $attachment['Attachment']['id']),
                            array(
                                'class' => 'btn btn-danger',
                                'confirm' => __('¿Estás seguro de que deseas eliminar el archivo "%s"?', $attachment['Attachment']['name'])
                            )
                        );
                        echo ' ';
                        ?>
                        <a target="_blank"
                            href="<?php echo $this->Html->url('/files_regional/' . $attachment['Attachment']['id'] . '/' . $attachment['Attachment']['name']); ?>">
                            <button type="button" class="btn btn-info"><?php echo __('Ver Adjunto'); ?></button>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center"><?php echo __('Sin información cargada'); ?></td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- Script para actualizar la vista al seleccionar una región -->
<script>
    $("#DataRegionId").change(function () {
        this.form.submit(); // 🔹 Recarga la vista automáticamente al seleccionar una región
    });
</script>