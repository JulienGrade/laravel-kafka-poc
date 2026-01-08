set -e
rpk topic create demo.poc --partitions 1 --replicas 1 || true
