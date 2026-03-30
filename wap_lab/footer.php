<?php if (!empty($movies)): ?>
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="search-filter-section text-center">
                                <?php
                                $total = count($movies);
                                $watched = count(array_filter($movies, fn($m) => $m['status'] === 'Watched'));
                                $planned = $total - $watched;
                                // $avgRating = $watched > 0 ? round(array_sum(array_column(array_filter($movies, fn($m) => $m['status'] === 'Watched' && $m['rating'] > 0), 'rating')) / $watched, 1) : 0;
                                ?>
                                <div class="row text-center">
                                    <div class="col-md-3">
                                        <div class="h4 text-primary mb-1">
                                            <i class="fas fa-film me-2"></i><?= $total ?>
                                        </div>
                                        <small class="text-muted">
                                            <?= (!empty($search) || !empty($filter)) ? 'Found' : 'Total' ?> Movies
                                        </small>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="h4 text-success mb-1">
                                            <i class="fas fa-check me-2"></i><?= $watched ?>
                                        </div>
                                        <small class="text-muted">Watched</small>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="h4 text-warning mb-1">
                                            <i class="fas fa-clock me-2"></i><?= $planned ?>
                                        </div>
                                        <small class="text-muted">Planned</small>
                                    </div>
                                    <!-- <div class="col-md-3">
                                        <div class="h4 text-info mb-1">
                                            <i class="fas fa-star me-2"></i><?= $avgRating ?>
                                        </div>
                                        <small class="text-muted">Avg Rating</small>
                                    </div> -->
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>